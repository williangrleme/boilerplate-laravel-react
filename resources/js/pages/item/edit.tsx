import { Form, Head } from '@inertiajs/react';
import ItemController from '@/actions/App/Http/Controllers/Web/ItemController';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Item } from '@/types/item';

interface Props {
    item: Item;
}

export default function ItemEdit({ item }: Props) {
    return (
        <>
            <Head title="Editar item" />

            <div className="max-w-xl space-y-6 p-4">
                <Heading
                    variant="small"
                    title="Editar item"
                    description={item.name}
                />

                <Form
                    {...ItemController.update.form(item.id)}
                    className="space-y-4"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="name">Nome</Label>
                                <Input
                                    id="name"
                                    name="name"
                                    defaultValue={item.name}
                                    required
                                    autoFocus
                                />
                                <InputError message={errors.name} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="description">Descrição</Label>
                                <Input
                                    id="description"
                                    name="description"
                                    defaultValue={item.description ?? ''}
                                />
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

ItemEdit.layout = {
    breadcrumbs: [
        { title: 'Itens', href: ItemController.index() },
        { title: 'Editar', href: ItemController.index() },
    ],
};
