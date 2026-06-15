import { Form, Head, Link, router } from '@inertiajs/react';
import ItemController from '@/actions/App/Http/Controllers/Web/ItemController';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { usePermissions } from '@/hooks/use-permissions';
import type { CategoryOption, Item } from '@/types/item';

interface Props {
    items: { data: Item[] };
    categories: CategoryOption[];
    filters: { search: string; category: string };
}

const ALL_CATEGORIES = 'all';

export default function ItemIndex({ items, categories, filters }: Props) {
    const { canCreate, canEdit, canDestroy, canActive } =
        usePermissions('items');

    const categoryName = (id: string | null): string | null =>
        id ? (categories.find((category) => category.id === id)?.name ?? null) : null;

    const filterByCategory = (value: string): void => {
        router.get(
            ItemController.index().url,
            value === ALL_CATEGORIES ? {} : { category: value },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    return (
        <>
            <Head title="Itens" />

            <div className="space-y-4 p-4">
                <div className="flex items-center justify-between gap-4">
                    <Heading
                        variant="small"
                        title="Itens"
                        description="Recursos do usuário autenticado"
                    />

                    {canCreate && (
                        <Button asChild>
                            <Link href={ItemController.create()}>Novo item</Link>
                        </Button>
                    )}
                </div>

                {categories.length > 0 && (
                    <div className="w-56">
                        <Select
                            defaultValue={filters.category || ALL_CATEGORIES}
                            onValueChange={filterByCategory}
                        >
                            <SelectTrigger>
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value={ALL_CATEGORIES}>
                                    Todas as categorias
                                </SelectItem>
                                {categories.map((category) => (
                                    <SelectItem
                                        key={category.id}
                                        value={category.id}
                                    >
                                        {category.name}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    </div>
                )}

                <div className="divide-y rounded-md border">
                    {items.data.map((item) => (
                        <div
                            key={item.id}
                            className="flex items-center justify-between gap-4 p-3"
                        >
                            <div className="flex min-w-0 items-center gap-3">
                                <span className="w-6 shrink-0 text-sm tabular-nums text-muted-foreground">
                                    {item.order}
                                </span>
                                <div className="min-w-0">
                                    <p className="truncate font-medium">
                                        {item.name}
                                    </p>
                                    {categoryName(item.category_id) && (
                                        <p className="truncate text-xs text-muted-foreground">
                                            {categoryName(item.category_id)}
                                        </p>
                                    )}
                                </div>
                            </div>

                            <div className="flex shrink-0 items-center gap-2">
                                {canActive ? (
                                    <Form {...ItemController.active.form(item.id)}>
                                        <button
                                            type="submit"
                                            className="cursor-pointer"
                                        >
                                            <Badge
                                                variant={
                                                    item.is_active
                                                        ? 'default'
                                                        : 'secondary'
                                                }
                                            >
                                                {item.is_active
                                                    ? 'Ativo'
                                                    : 'Inativo'}
                                            </Badge>
                                        </button>
                                    </Form>
                                ) : (
                                    <Badge
                                        variant={
                                            item.is_active
                                                ? 'default'
                                                : 'secondary'
                                        }
                                    >
                                        {item.is_active ? 'Ativo' : 'Inativo'}
                                    </Badge>
                                )}

                                {canEdit && (
                                    <>
                                        <Form
                                            {...ItemController.move.form(
                                                item.id,
                                            )}
                                        >
                                            <input
                                                type="hidden"
                                                name="order"
                                                value={item.order - 1}
                                                readOnly
                                            />
                                            <Button
                                                variant="outline"
                                                size="icon"
                                                type="submit"
                                                disabled={item.order <= 1}
                                                aria-label="Mover para cima"
                                            >
                                                ↑
                                            </Button>
                                        </Form>

                                        <Form
                                            {...ItemController.move.form(
                                                item.id,
                                            )}
                                        >
                                            <input
                                                type="hidden"
                                                name="order"
                                                value={item.order + 1}
                                                readOnly
                                            />
                                            <Button
                                                variant="outline"
                                                size="icon"
                                                type="submit"
                                                aria-label="Mover para baixo"
                                            >
                                                ↓
                                            </Button>
                                        </Form>

                                        <Button
                                            variant="outline"
                                            size="sm"
                                            asChild
                                        >
                                            <Link
                                                href={ItemController.edit(
                                                    item.id,
                                                )}
                                            >
                                                Editar
                                            </Link>
                                        </Button>
                                    </>
                                )}

                                {canDestroy && (
                                    <Form
                                        {...ItemController.destroy.form(item.id)}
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
