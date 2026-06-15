import { Form, Head } from '@inertiajs/react';
import ItemController from '@/actions/App/Http/Controllers/Web/ItemController';
import { SelectField } from '@/components/form/select-field';
import { TextField } from '@/components/form/text-field';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import type { CategoryOption } from '@/types/item';

interface Props {
    categories: CategoryOption[];
}

export default function ItemCreate({ categories }: Props) {
    const options = categories.map((category) => ({
        value: category.id,
        label: category.name,
    }));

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
                            <TextField
                                label="Nome"
                                name="name"
                                required
                                autoFocus
                                error={errors.name}
                            />

                            <TextField
                                label="Descrição"
                                name="description"
                                error={errors.description}
                            />

                            <SelectField
                                label="Categoria"
                                name="category_id"
                                options={options}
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
                                    defaultChecked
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

ItemCreate.layout = {
    breadcrumbs: [
        { title: 'Itens', href: ItemController.index() },
        { title: 'Novo', href: ItemController.create() },
    ],
};
