import { Label } from '@/components/ui/label';
import type { AdminOption } from '@/types/admin';

interface CheckboxGroupProps {
    label: string;
    name: string;
    options: AdminOption[];
    selected?: string[];
}

export function CheckboxGroup({
    label,
    name,
    options,
    selected = [],
}: CheckboxGroupProps) {
    return (
        <div className="grid gap-2">
            <Label>{label}</Label>
            <div className="grid gap-2 rounded-md border p-3 sm:grid-cols-2">
                {options.map((option) => (
                    <label
                        key={option.value}
                        className="flex items-center gap-2 text-sm"
                    >
                        <input
                            type="checkbox"
                            name={name}
                            value={option.value}
                            defaultChecked={selected.includes(option.value)}
                            className="size-4 rounded border-input"
                        />
                        {option.label}
                    </label>
                ))}
            </div>
        </div>
    );
}
