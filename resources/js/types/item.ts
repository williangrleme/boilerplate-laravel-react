export interface Item {
    id: string;
    category_id: string | null;
    name: string;
    description: string | null;
    is_active: boolean;
    created_at: string | null;
    updated_at: string | null;
    deleted_at: string | null;
}
