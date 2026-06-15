import InputError from '@/components/input-error';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

export interface SelectOption {
    value: string;
    label: string;
}

interface SelectFieldProps {
    label: string;
    name: string;
    options: SelectOption[];
    defaultValue?: string | undefined;
    placeholder?: string | undefined;
    error?: string | undefined;
}

export function SelectField({
    label,
    name,
    options,
    defaultValue,
    placeholder,
    error,
}: SelectFieldProps) {
    return (
        <div className="grid gap-2">
            <Label htmlFor={name}>{label}</Label>
            <Select
                name={name}
                {...(defaultValue !== undefined ? { defaultValue } : {})}
            >
                <SelectTrigger id={name}>
                    <SelectValue placeholder={placeholder ?? 'Selecione'} />
                </SelectTrigger>
                <SelectContent>
                    {options.map((option) => (
                        <SelectItem key={option.value} value={option.value}>
                            {option.label}
                        </SelectItem>
                    ))}
                </SelectContent>
            </Select>
            <InputError message={error} />
        </div>
    );
}
