import { DataManager } from './data-manager';
import { UiManager } from './ui-manager';
import { SecurityManager } from './security-manager';
import { RouterProvider } from './application';

export abstract class AbstractPage extends DataManager {
    protected ui!: UiManager;

    protected securityManager!: SecurityManager;

    injectServices(routerProvider: RouterProvider, ui: UiManager, securityManager: SecurityManager) {
        this.getRouter = routerProvider;
        this.securityManager = securityManager;
        this.ui = ui;
    }

    protected getRouter!: RouterProvider;

    async sendRequest<R>(action: string, parameters: Params = {}): Promise<R> {
        const router = await this.getRouter();
        return router.sendRequest<R>(action, parameters);
    }

    confirm(
        message: string,
        onConfirm?: () => void | PromiseLike<void>,
    ): Promise<boolean> {
        return this.ui.confirm(message, onConfirm);
    }

    abstract init(): void;
}
