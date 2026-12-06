import { getFileSelector, uploadFile, uploadFiles } from '../support/commands';
import { pathWithLocale, resetTestData } from '../support/utils';

const PLAY_WAIT = 1500;
const PLAY_MIN_DURATION = 1;
const PLAY_MAX_DURATION = 2;

// eslint-disable-next-line no-magic-numbers -- 8 MiB + 1 KiB
const CHUNKED_FILE_SIZE = 8 * 1024 * 1024 + 1024;
const CHUNKED_FILE_FILLER = 0x65;

function waitForPlayerStart(selector: string) {
    cy.get(selector).then(async $media => {
        const media = $media[0] as HTMLMediaElement;

        if (!media.paused && !media.ended) {
            return;
        }

        return new Promise<void>(resolve => {
            media.addEventListener('playing', () => resolve(), { once: true });
        });
    });
}

function playPlayer(mediaSelector: string) {
    cy.get('media-play-button').filter(':visible').click();

    waitForPlayerStart(mediaSelector);
}


function pausePlayerAndAssertElapsed(mediaSelector: string) {
    playPlayer(mediaSelector);
    cy.wait(PLAY_WAIT);

    if (mediaSelector === 'video') {
        cy.get('video-neutral-skin').trigger('mouseover');
    }

    cy.get('media-controls-content media-play-button')
        .click();

    cy.get(mediaSelector).should($el => {
        const media = $el[0] as HTMLMediaElement;

        expect(media.paused).to.eq(true);
        expect(media.currentTime).to.be.at.least(PLAY_MIN_DURATION);
        expect(media.currentTime).to.be.lessThan(PLAY_MAX_DURATION);
    });
}

describe('user-files', () => {
    beforeEach(() => {
        resetTestData();
        cy.login();
        cy.visit(pathWithLocale('/user/files/'));
    });

    it('should be accessible', () => {
        cy.location('pathname').should('eq', pathWithLocale('/user/files/'));
        cy.get('.main-header h1').should('be.visible');
        cy.get('.add-button').should('exist');
    });

    it('should be empty by default', () => {
        cy.get('#alert-empty-dir').should('be.visible');
    });

    it('should allow file upload', () => {
        const { basename, selector } = uploadFile('cypress/fixtures/files/test.txt');

        cy.get(`${selector} > .file-name`).should('contain', basename);
        cy.get(`${selector} > .file-size`).should('contain', '13 B');

        cy.dropdownItem('.download-file', selector).click();
        cy.readFile('cypress/downloads/test.txt', 'binary').then(buffer => {
            cy.readFile('cypress/fixtures/files/test.txt', 'binary').should('deep.equal', buffer);
        });
    });

    it('should allow chunked file upload', () => {
        // Must exceed UploadManager CHUNK_SIZE (8 MiB). ASCII fill: uploadFile() uses
        // cy.intercept(), which UTF-8-mangles high bytes on small last chunks.
        const fileSize = CHUNKED_FILE_SIZE;
        const filePath = 'cypress/fixtures/files/chunked.bin';
        const contents = Cypress.Buffer.alloc(fileSize, CHUNKED_FILE_FILLER);

        cy.writeFile(filePath, contents, null);

        const { basename, selector } = uploadFile(filePath);

        cy.get(`${selector} > .file-name`).should('contain', basename);

        cy.dropdownItem('.download-file', selector).click();
        cy.readFile(`cypress/downloads/${basename}`, null).should(downloaded => {
            const buffer = Cypress.Buffer.from(downloaded as ArrayBuffer);

            expect(buffer.length).to.eq(fileSize);
            expect(buffer.equals(contents)).to.eq(true);
        });
    });

    it('should allow to remove file', () => {
        const { selector } = uploadFile('cypress/fixtures/files/test.txt');

        cy.intercept('DELETE', pathWithLocale('/user/files')).as('deleteFiles');

        cy.get(`${selector} .file-remove`).click();
        cy.confirmModal();

        cy.wait('@deleteFiles');

        cy.get(selector).should('not.exist');
    });

    it('should allow multiple files upload', () => {
        uploadFiles(['cypress/fixtures/files/test.txt', 'cypress/fixtures/files/test.txt'], ['a.txt', 'b.txt']);
    });

    it('should handle text', () => {
        const { basename, selector } = uploadFile('cypress/fixtures/files/test.txt');
        const CONTENT = 'Hello world!\n';

        cy.dropdownItem('.display-file', selector).click();
        cy.get('h1').should('have.text', basename);
        cy.get('pre').should('have.text', CONTENT);
    });

    it('should handle image', () => {
        const { basename, selector } = uploadFile('cypress/fixtures/files/test.png');

        cy.dropdownItem('.download-file', selector).invoke('attr', 'href').then(href => {
            cy.dropdownItem('.display-file', selector, true).click();

            cy.get('h1').should('have.text', basename);
            cy.get('main img').should('have.attr', 'src').and('equal', href);
        });
    });

    it('should handle audio', () => {
        const { basename, selector } = uploadFile('cypress/fixtures/files/test.mp3');

        cy.dropdownItem('.play-file', selector).click();
        cy.get('h1').should('have.text', basename);

        pausePlayerAndAssertElapsed('audio');
    });

    it('should handle video', () => {
        const { basename, selector } = uploadFile('cypress/fixtures/files/test.mp4');

        cy.dropdownItem('.play-file', selector).click();
        cy.get('h1').should('have.text', basename);

        pausePlayerAndAssertElapsed('video');
    });

    it('should allow directory download as zip', () => {
        uploadFiles(
            ['cypress/fixtures/files/test.txt', 'cypress/fixtures/files/test.txt'],
            ['folder/a.txt', 'folder/b.txt'],
        );

        const dirSelector = getFileSelector('folder');

        cy.dropdownItem('.download-file', dirSelector).click();

        cy.readFile('cypress/downloads/folder.zip', null).should('not.be.null');

        cy.task('listZipEntries', 'cypress/downloads/folder.zip').should('deep.equal', ['a.txt', 'b.txt']);
    });

    it('should download the root directory as athorrent-export.zip', () => {
        uploadFiles(
            ['cypress/fixtures/files/test.txt', 'cypress/fixtures/files/test.txt'],
            ['a.txt', 'b.txt'],
        );

        cy.get('.download-directory').click();

        cy.readFile('cypress/downloads/athorrent-export.zip', null).should('not.be.null');
        cy.task('listZipEntries', 'cypress/downloads/athorrent-export.zip').should('deep.equal', ['a.txt', 'b.txt']);
    });

    // @TODO check directory upload

    // @TODO check inner directories
});
