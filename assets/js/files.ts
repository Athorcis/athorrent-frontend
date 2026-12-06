import '../css/files.scss';
import { AbstractPage } from './core/abstract-page';
import { Application } from './core/application';
import { on } from './core/events';
import { decodeBase64, getQueryParam, noParallelRun, withButtonLoading } from './core/utils';
import { t } from './core/translator';
import type { DropzoneFile } from 'dropzone';
import type { DropzoneType, UploadManagerInterface } from './core/upload-manager';

class FilesPage extends AbstractPage {
    private uploadManager: UploadManagerInterface | null = null;

    init() {
        on(document, 'click', new Map([
            ['.add-sharing', this.onSharingAdd],
            ['.sharing-remove', this.onSharingRemove],
            ['.sharing-link', this.onSharingLink],
            ['.file-remove', this.onFileRemove],
            ['.add-file', this.onAddFile],
            ['.add-directory', this.onAddDirectory],
        ]));

        this.initFileDropdowns();
    }

    initFileDropdowns() {
        for (const d of Array.from(document.querySelectorAll('.file-dropdown'))) {
            d.addEventListener('beforetoggle', this.onBeforeFileDropdownToggle as EventListener, { once: true });
        }
    }

    getFilePath(element: HTMLElement) {
        return decodeBase64(this.getItemId('file', element));
    }

    getSharingId(element: HTMLElement, selector: string) {
        return this.getItemId('sharing', element, selector);
    }

    getFileName(element: HTMLElement) {
        const encodedName = this.getItemData('file', element, 'name');

        if (encodedName === null) {
            throw new Error('all files are supposed to have a data-name attribute');
        }

        return decodeBase64(encodedName);
    }

    getFileMimeType(element: HTMLElement) {
        return this.getItemData('file', element, 'mime');
    }

    /** Dropdown actions close the menu; show loading on the visible ellipsis trigger instead. */
    private getFileMenuTrigger(element: HTMLElement): HTMLElement {
        return element.closest('.file-buttons')?.querySelector(':scope > button[popovertarget]') ?? element;
    }

    isFilePlayable(element: HTMLElement): CanPlayTypeResult {
        const mimeType = this.getFileMimeType(element);

        if (!mimeType) {
            return '';
        }

        return this.detectMediaTypeSupport(mimeType);
    }

    modalSharingLink(link: string) {
        const anchorEl = document.createElement('a');
        anchorEl.setAttribute('href', link);
        anchorEl.textContent = link;

        this.ui.showCopyableModal({
            title: t('files.sharingLink'),
            value: link,
            content: anchorEl,
            id: 'dialog-sharing-link',
        });
    }

    async updateFileList() {
        const data = await this.sendRequest<string>('listFiles', { path: getQueryParam('path')! });

        const content = document.querySelector('.main-header')!.nextElementSibling!;
        const newContent = document.createRange().createContextualFragment(data);

        content.replaceWith(newContent);

        this.initFileDropdowns();
    }

    onSharingAdd = noParallelRun(async (event: MouseEvent) => {
        const target = event.target as HTMLElement;
        let link: string | undefined;

        await withButtonLoading(this.getFileMenuTrigger(target), async () => {
            ({ url: link } = await this.sendRequest<{ url: string }>('addSharing', {
                path: this.getFilePath(target),
            }));

            await this.updateFileList();
        });

        if (link) {
            this.modalSharingLink(link);
        }
    });

    onSharingRemove = noParallelRun(async (event: MouseEvent) => {
        const target = event.target as HTMLElement;

        await this.confirm(
            t('sharings.removalConfirmation', { path: this.getFileName(target) }),
            async () => {
                await this.sendRequest('removeSharing', {
                    id: this.getSharingId(target, '.sharing-remove'),
                });

                await this.updateFileList();
            },
        );
    });

    onSharingLink = (event: MouseEvent) => {
        const target = (event.target as HTMLElement).closest<HTMLAnchorElement>('.sharing-link')!;
        this.modalSharingLink(target.getAttribute('href')!);
        event.preventDefault();
    };

    onFileRemove = noParallelRun(async (event: MouseEvent) => {
        const target = event.target as HTMLElement;

        await this.confirm(
            t('files.removalConfirmation', { entry: this.getFileName(target) }),
            async () => {
                await this.sendRequest('removeFile', {
                    path: this.getFilePath(target),
                });

                if (document.querySelectorAll('.file').length > 1) {
                    this.getItem('file', target).remove();
                }
                else {
                    await this.updateFileList();
                }
            },
        );
    });

    onBeforeFileDropdownToggle = (event: ToggleEvent) => {
        if (event.newState === 'open') {
            const dropdownMenu = event.target as HTMLUListElement;

            const playable = this.isFilePlayable(dropdownMenu);

            if (playable === '') {
                const playItem = dropdownMenu.querySelector('.play-item') as HTMLElement | undefined;

                if (playItem) {
                    playItem.setAttribute('hidden', '');
                }
            }
        }
    };

    detectMediaTypeSupport(mimeType: string): CanPlayTypeResult {
        const match = mimeType.match(/^(audio|video)\//);

        if (match) {
            const type = match[1] as 'audio' | 'video';
            const mediaEl = document.createElement(type);

            return mediaEl.canPlayType(mimeType);
        }

        return '';
    }

    protected async triggerFileUpload(type: DropzoneType) {
        const path = getQueryParam('path') as string | undefined ?? '';

        if (this.uploadManager === null) {
            const { UploadManager } = await import('./core/upload-manager');
            this.uploadManager = new UploadManager(await this.getRouter(), this.securityManager, this.ui);
        }

        this.uploadManager.trigger({
            title: t('files.upload'),
            route: 'addFile',
            type,

            dropzone: {
                maxFilesize: 10_000,
                autoQueue: false,
            },

            init: (dropzone, modal) => {
                dropzone.on('addedfiles', async (files: DropzoneFile[]) => {
                    // files is typed as an array in dropzone despite being a FileFile at runtime
                    const filenames = Array.from(files).map(file => file.webkitRelativePath || file.name);

                    const result = await this.sendRequest<{ exists: string[] }>('doesFilesExist', {
                        path,
                        filenames,
                    });

                    if (result.exists.length > 0 && !(await this.confirm(t('files.overwriteConfirm')))) {
                        modal.close();
                        return;
                    }

                    dropzone.enqueueFiles(Array.from(files).filter(file => file.status !== 'error'));
                });

                dropzone.on('sending', (file: DropzoneFile, xhr: XMLHttpRequest, formData: FormData) => {
                    formData.append('path', path);
                    formData.append('overwrite', 'true');
                });
            },

            complete: async filesUploaded => {
                if (filesUploaded > 0) {
                    await this.updateFileList();
                }
            },
        });
    }

    onAddFile = () => {
        this.triggerFileUpload('file');
    };

    onAddDirectory = () => {
        this.triggerFileUpload('directory');
    };
}

Application.create().run(FilesPage);
