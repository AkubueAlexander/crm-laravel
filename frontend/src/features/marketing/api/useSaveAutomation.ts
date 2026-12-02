import { useMutation, useQueryClient } from '@tanstack/react-query';
import { apiClient } from '@/shared/lib/apiClient';
import { useTenant } from '@/shared/hooks/useTenant';
import { automationSchema } from '../schemas/automation';
import type { AutomationPayload } from '../schemas/automationForm';
import { automationDetailKey } from './useAutomation';
import { automationsListKey } from './useAutomations';


export function useCreateAutomation() {
    const queryClient = useQueryClient();
    const { tenant } = useTenant();

    return useMutation({
        mutationFn: async (payload: AutomationPayload) => {
            const { data } = await apiClient.post('/automations', payload);
            return automationSchema.parse(data);
        },
        onSettled: () => queryClient.invalidateQueries({ queryKey: automationsListKey(tenant?.id) }),
    });
}

export function useUpdateAutomation(id: number) {
    const queryClient = useQueryClient();
    const { tenant } = useTenant();

    return useMutation({
        mutationFn: async (payload: AutomationPayload) => {
            const { data } = await apiClient.put(`/automations/${id}`, payload);
            return automationSchema.parse(data);
        },
        onSettled: async () => {
            await Promise.all([
                queryClient.invalidateQueries({ queryKey: automationsListKey(tenant?.id) }),
                queryClient.invalidateQueries({ queryKey: automationDetailKey(tenant?.id, id) }),
            ]);
        },
    });
}
