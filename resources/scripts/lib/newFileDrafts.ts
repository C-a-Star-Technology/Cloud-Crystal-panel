const draftPrefix = 'pterodactyl:new-file:';
const accountPrefix = (accountUuid: string) => `${draftPrefix}account:${accountUuid}:`;

export const getNewFileDraftKey = (accountUuid: string, serverUuid: string, directory: string) =>
    `${accountPrefix(accountUuid)}${serverUuid}:${directory}`;

// Without an account, discard all drafts. Legacy drafts have no verifiable owner.
export const clearNewFileDrafts = (accountUuid?: string) => {
    const keepPrefix = accountUuid ? accountPrefix(accountUuid) : undefined;

    try {
        for (let i = sessionStorage.length - 1; i >= 0; i--) {
            const key = sessionStorage.key(i);
            if (key?.startsWith(draftPrefix) && (!keepPrefix || !key.startsWith(keepPrefix))) {
                sessionStorage.removeItem(key);
            }
        }
    } catch {
        // Storage can be blocked by browser settings; keep login and logout usable.
    }
};
