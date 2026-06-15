import { Form, Head, Link } from '@inertiajs/react';
import UserController from '@/actions/App/Http/Controllers/Web/UserController';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { usePermissions } from '@/hooks/use-permissions';
import type { AdminUser } from '@/types/admin';

interface Props {
    users: { data: AdminUser[] };
}

export default function UserIndex({ users }: Props) {
    const { canCreate, canEdit, canDestroy } = usePermissions('users');

    return (
        <>
            <Head title="Usuários" />

            <div className="space-y-4 p-4">
                <div className="flex items-center justify-between">
                    <Heading
                        variant="small"
                        title="Usuários"
                        description="Administração de usuários"
                    />

                    {canCreate && (
                        <Button asChild>
                            <Link href={UserController.create()}>
                                Novo usuário
                            </Link>
                        </Button>
                    )}
                </div>

                <div className="divide-y rounded-md border">
                    {users.data.map((user) => (
                        <div
                            key={user.id}
                            className="flex items-center justify-between gap-4 p-3"
                        >
                            <div className="min-w-0">
                                <p className="truncate font-medium">
                                    {user.name}
                                </p>
                                <p className="truncate text-sm text-muted-foreground">
                                    {user.email}
                                </p>
                                <div className="mt-1 flex flex-wrap gap-1">
                                    {user.roles.map((role) => (
                                        <Badge key={role} variant="secondary">
                                            {role}
                                        </Badge>
                                    ))}
                                </div>
                            </div>

                            <div className="flex shrink-0 gap-2">
                                {canEdit && (
                                    <Button variant="outline" size="sm" asChild>
                                        <Link href={UserController.edit(user.id)}>
                                            Editar
                                        </Link>
                                    </Button>
                                )}

                                {canDestroy && (
                                    <Form {...UserController.destroy.form(user.id)}>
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

                    {users.data.length === 0 && (
                        <p className="p-3 text-sm text-muted-foreground">
                            Nenhum usuário cadastrado.
                        </p>
                    )}
                </div>
            </div>
        </>
    );
}

UserIndex.layout = {
    breadcrumbs: [{ title: 'Usuários', href: UserController.index() }],
};
