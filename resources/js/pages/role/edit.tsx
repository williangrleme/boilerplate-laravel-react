import { Form, Head } from '@inertiajs/react';
import RoleController from '@/actions/App/Http/Controllers/Web/RoleController';
import { CheckboxGroup } from '@/components/form/checkbox-group';
import { TextField } from '@/components/form/text-field';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import type { AdminOption, AdminRole } from '@/types/admin';

interface Props {
    role: AdminRole;
    permissions: AdminOption[];
}

export default function RoleEdit({ role, permissions }: Props) {
    return (
        <>
            <Head title="Editar papel" />

            <div className="max-w-xl space-y-6 p-4">
                <Heading
                    variant="small"
                    title="Editar papel"
                    description={role.name}
                />

                <Form
                    {...RoleController.update.form(role.id)}
                    className="space-y-4"
                >
                    {({ processing, errors }) => (
                        <>
                            <TextField
                                label="Nome"
                                name="name"
                                defaultValue={role.name}
                                required
                                autoFocus
                                error={errors.name}
                            />
                            <CheckboxGroup
                                label="Permissões"
                                name="permissions[]"
                                options={permissions}
                                selected={role.permissions}
                            />

                            <Button type="submit" disabled={processing}>
                                Salvar
                            </Button>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

RoleEdit.layout = {
    breadcrumbs: [
        { title: 'Papéis', href: RoleController.index() },
        { title: 'Editar', href: RoleController.index() },
    ],
};
