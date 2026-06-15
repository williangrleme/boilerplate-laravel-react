import { Form, Head, Link } from '@inertiajs/react';
import ItemController from '@/actions/App/Http/Controllers/Web/ItemController';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { usePermissions } from '@/hooks/use-permissions';
import type { Item } from '@/types/item';

interface Props {
    items: { data: Item[] };
}

export default function ItemIndex({ items }: Props) {
    const { canCreate, canEdit, canDestroy } = usePermissions('items');

    return (
        <>
            <Head title="Itens" />

            <div className="space-y-4 p-4">
                <div className="flex items-center justify-between">
                    <Heading
                        variant="small"
                        title="Itens"
                        description="Recursos do usuário autenticado"
                    />

                    {canCreate && (
                        <Button asChild>
                            <Link href={ItemController.create()}>
                                Novo item
                            </Link>
                        </Button>
                    )}
                </div>

                <div className="divide-y rounded-md border">
                    {items.data.map((item) => (
                        <div
                            key={item.id}
                            className="flex items-center justify-between gap-4 p-3"
                        >
                            <div className="min-w-0">
                                <p className="truncate font-medium">
                                    {item.name}
                                </p>
                                {item.description && (
                                    <p className="truncate text-sm text-muted-foreground">
                                        {item.description}
                                    </p>
                                )}
                            </div>

                            <div className="flex shrink-0 gap-2">
                                {canEdit && (
                                    <Button variant="outline" size="sm" asChild>
                                        <Link
                                            href={ItemController.edit(item.id)}
                                        >
                                            Editar
                                        </Link>
                                    </Button>
                                )}

                                {canDestroy && (
                                    <Form
                                        {...ItemController.destroy.form(
                                            item.id,
                                        )}
                                    >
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

                    {items.data.length === 0 && (
                        <p className="p-3 text-sm text-muted-foreground">
                            Nenhum item cadastrado.
                        </p>
                    )}
                </div>
            </div>
        </>
    );
}

ItemIndex.layout = {
    breadcrumbs: [{ title: 'Itens', href: ItemController.index() }],
};
