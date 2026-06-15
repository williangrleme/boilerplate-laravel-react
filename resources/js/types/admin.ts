export interface AdminUser {
    id: number;
    name: string;
    email: string;
    cpf: string | null;
    mobile_number: string | null;
    roles: string[];
    created_at: string | null;
}

export interface AdminRole {
    id: number;
    name: string;
    permissions: string[];
}

export interface AdminOption {
    value: string;
    label: string;
}
