import { Form, Head } from '@inertiajs/react';
import RoleController from '@/actions/App/Http/Controllers/Web/RoleController';
import { CheckboxGroup } from '@/components/form/checkbox-group';
import { TextField } from '@/components/form/text-field';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import type { AdminOption } from '@/types/admin';

interface Props {
    permissions: AdminOption[];
}

export default function RoleCreate({ permissions }: Props) {
    return (
        <>
            <Head title="Novo papel" />

            <div className="max-w-xl space-y-6 p-4">
                <Heading
                    variant="small"
                    title="Novo papel"
                    description="Cadastrar um papel"
                />

                <Form {...RoleController.store.form()} className="space-y-4">
                    {({ processing, errors }) => (
                        <>
                            <TextField
                                label="Nome"
                                name="name"
                                required
                                autoFocus
                                error={errors.name}
                            />
                            <CheckboxGroup
                                label="Permissões"
                                name="permissions[]"
                                options={permissions}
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

RoleCreate.layout = {
    breadcrumbs: [
        { title: 'Papéis', href: RoleController.index() },
        { title: 'Novo', href: RoleController.create() },
    ],
};
