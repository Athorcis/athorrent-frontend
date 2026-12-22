import { defineConfig } from 'cypress';
import AdmZip from 'adm-zip';

export default defineConfig({

    expose: {
        locale: 'fr',
    },

    // Work around intermittent Chrome native-network Fetch failures in Cypress 16.5.x.
    // https://github.com/cypress-io/cypress/issues/35816
    forceHttp1: true,

    e2e: {
        baseUrl: 'https://athorrent.local',

        modifyObstructiveCode: false,

        // Video.js HTML skins render controls inside open shadow roots.
        includeShadowDom: true,

        setupNodeEvents(on, config) {
            on('task', {
                listZipEntries(filePath) {
                    const zip = new AdmZip(filePath);

                    return zip.getEntries()
                        .filter(entry => !entry.isDirectory)
                        .map(entry => entry.entryName)
                        .sort();
                },
            });
        },
    },

    hosts: {
        'athorrent.local': '127.0.0.1',
    },
});
