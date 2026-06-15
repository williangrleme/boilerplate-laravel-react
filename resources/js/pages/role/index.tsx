import { Form, Head, Link } from '@inertiajs/react';
import RoleController from '@/actions/App/Http/Controllers/Web/RoleController';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { usePermissions } from '@/hooks/use-permissions';
import type { AdminRole } from '@/types/admin';

interface Props {
    roles: { data: AdminRole[] };
}

export default function RoleIndex({ roles }: Props) {
    const { canCreate, canEdit, canDestroy } = usePermissions('roles');

    return (
        <>
            <Head title="Papéis" />

            <div className="space-y-4 p-4">
                <div className="flex items-center justify-between">
                    <Heading
                        variant="small"
                        title="Papéis"
                        description="Administração de papéis e permissões"
                    />

                    {canCreate && (
                        <Button asChild>
                            <Link href={RoleController.create()}>Novo papel</Link>
                        </Button>
                    )}
                </div>

                <div className="divide-y rounded-md border">
                    {roles.data.map((role) => (
                        <div
                            key={role.id}
                            className="flex items-center justify-between gap-4 p-3"
                        >
                            <div className="min-w-0">
                                <p className="truncate font-medium">
                                    {role.name}
                                </p>
                                <p className="text-sm text-muted-foreground">
                                    {role.permissions.length} permissões
                                </p>
                            </div>

                            <div className="flex shrink-0 gap-2">
                                {canEdit && (
                                    <Button variant="outline" size="sm" asChild>
                                        <Link href={RoleController.edit(role.id)}>
                                            Editar
                                        </Link>
                                    </Button>
                                )}

                                {canDestroy && (
                                    <Form {...RoleController.destroy.form(role.id)}>
                                        <Button
                                            variant="destructive"
                                            size="sm"
                                            type="submit"
                                        >
                                            Excluir
                                        </Button>
                                    </Form>
                                )}
                            </div>
                        </div>
                    ))}

                    {roles.data.length === 0 && (
                        <p className="p-3 text-sm text-muted-foreground">
                            Nenhum papel cadastrado.
                        </p>
                    )}
                </div>
            </div>
        </>
    );
}

RoleIndex.layout = {
    breadcrumbs: [{ title: 'Papéis', href: RoleController.index() }],
};
