import { Form, Head } from '@inertiajs/react';
import ItemController from '@/actions/App/Http/Controllers/Web/ItemController';
import { SelectField } from '@/components/form/select-field';
import { TextField } from '@/components/form/text-field';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import type { CategoryOption, Item } from '@/types/item';

interface Props {
    item: Item;
    categories: CategoryOption[];
}

export default function ItemEdit({ item, categories }: Props) {
    const options = categories.map((category) => ({
        value: category.id,
        label: category.name,
    }));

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
                            <TextField
                                label="Nome"
                                name="name"
                                defaultValue={item.name}
                                required
                                autoFocus
                                error={errors.name}
                            />

                            <TextField
                                label="Descrição"
                                name="description"
                                defaultValue={item.description ?? ''}
                                error={errors.description}
                            />

                            <SelectField
                                label="Categoria"
                                name="category_id"
                                options={options}
                                defaultValue={item.category_id ?? undefined}
                                placeholder="Sem categoria"
                                error={errors.category_id}
                            />

                            <div className="flex items-center gap-2">
                                <input type="hidden" name="is_active" value="0" />
                                <input
                                    id="is_active"
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    defaultChecked={item.is_active}
                                    className="size-4 rounded border-input"
                                />
                                <Label htmlFor="is_active">Ativo</Label>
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
