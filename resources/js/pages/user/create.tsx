import { Form, Head } from '@inertiajs/react';
import UserController from '@/actions/App/Http/Controllers/Web/UserController';
import { CheckboxGroup } from '@/components/form/checkbox-group';
import { TextField } from '@/components/form/text-field';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import type { AdminOption } from '@/types/admin';

interface Props {
    roles: AdminOption[];
}

export default function UserCreate({ roles }: Props) {
    return (
        <>
            <Head title="Novo usuário" />

            <div className="max-w-xl space-y-6 p-4">
                <Heading
                    variant="small"
                    title="Novo usuário"
                    description="Cadastrar um usuário"
                />

                <Form {...UserController.store.form()} className="space-y-4">
                    {({ processing, errors }) => (
                        <>
                            <TextField
                                label="Nome"
                                name="name"
                                required
                                autoFocus
                                error={errors.name}
                            />
                            <TextField
                                label="E-mail"
                                name="email"
                                type="email"
                                required
                                error={errors.email}
                            />
                            <TextField
                                label="CPF"
                                name="cpf"
                                error={errors.cpf}
                            />
                            <TextField
                                label="Celular"
                                name="mobile_number"
                                error={errors.mobile_number}
                            />
                            <TextField
                                label="Senha"
                                name="password"
                                type="password"
                                required
                                error={errors.password}
                            />
                            <CheckboxGroup
                                label="Papéis"
                                name="roles[]"
                                options={roles}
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

UserCreate.layout = {
    breadcrumbs: [
        { title: 'Usuários', href: UserController.index() },
        { title: 'Novo', href: UserController.create() },
    ],
};
