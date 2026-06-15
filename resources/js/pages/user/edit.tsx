import { Form, Head } from '@inertiajs/react';
import UserController from '@/actions/App/Http/Controllers/Web/UserController';
import { CheckboxGroup } from '@/components/form/checkbox-group';
import { TextField } from '@/components/form/text-field';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import type { AdminOption, AdminUser } from '@/types/admin';

interface Props {
    user: AdminUser;
    roles: AdminOption[];
}

export default function UserEdit({ user, roles }: Props) {
    return (
        <>
            <Head title="Editar usuário" />

            <div className="max-w-xl space-y-6 p-4">
                <Heading
                    variant="small"
                    title="Editar usuário"
                    description={user.name}
                />

                <Form
                    {...UserController.update.form(user.id)}
                    className="space-y-4"
                >
                    {({ processing, errors }) => (
                        <>
                            <TextField
                                label="Nome"
                                name="name"
                                defaultValue={user.name}
                                required
                                autoFocus
                                error={errors.name}
                            />
                            <TextField
                                label="E-mail"
                                name="email"
                                type="email"
                                defaultValue={user.email}
                                required
                                error={errors.email}
                            />
                            <TextField
                                label="CPF"
                                name="cpf"
                                defaultValue={user.cpf ?? ''}
                                error={errors.cpf}
                            />
                            <TextField
                                label="Celular"
                                name="mobile_number"
                                defaultValue={user.mobile_number ?? ''}
                                error={errors.mobile_number}
                            />
                            <TextField
                                label="Senha (em branco mantém a atual)"
                                name="password"
                                type="password"
                                error={errors.password}
                            />
                            <CheckboxGroup
                                label="Papéis"
                                name="roles[]"
                                options={roles}
                                selected={user.roles}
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

UserEdit.layout = {
    breadcrumbs: [
        { title: 'Usuários', href: UserController.index() },
        { title: 'Editar', href: UserController.index() },
    ],
};
