import { Form, Head } from '@inertiajs/react';
import ItemController from '@/actions/App/Http/Controllers/Web/ItemController';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

export default function ItemCreate() {
    return (
        <>
            <Head title="Novo item" />

            <div className="max-w-xl space-y-6 p-4">
                <Heading
                    variant="small"
                    title="Novo item"
                    description="Cadastrar um novo item"
                />

                <Form {...ItemController.store.form()} className="space-y-4">
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="name">Nome</Label>
                                <Input
                                    id="name"
                                    name="name"
                                    required
                                    autoFocus
                                />
                                <InputError message={errors.name} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="description">Descrição</Label>
                                <Input id="description" name="description" />
                                <InputError message={errors.description} />
                            </div>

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

ItemCreate.layout = {
    breadcrumbs: [
        { title: 'Itens', href: ItemController.index() },
        { title: 'Novo', href: ItemController.create() },
    ],
};
