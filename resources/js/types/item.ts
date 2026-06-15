export interface Item {
    id: string;
    category_id: string | null;
    name: string;
    description: string | null;
    is_active: boolean;
    order: number;
    created_at: string | null;
    updated_at: string | null;
    deleted_at: string | null;
}

export interface CategoryOption {
    id: string;
    name: string;
}
