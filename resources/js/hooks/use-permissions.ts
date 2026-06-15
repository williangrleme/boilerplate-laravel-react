import { usePage } from '@inertiajs/react';

/**
 * Reads the resource permissions shared by HandleInertiaRequests.
 * Hiding UI is convenience only — the backend always enforces check-permission.
 */
export function usePermissions(resource: string) {
    const { permissions } = usePage().props;
    const actions = permissions[resource] ?? [];

    const can = (action: string): boolean => actions.includes(action);

    return {
        can,
        canIndex: can('index'),
        canCreate: can('create'),
        canEdit: can('edit'),
        canDestroy: can('destroy'),
        canActive: can('active'),
    };
}
