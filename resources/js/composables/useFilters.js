import { router, usePage } from '@inertiajs/vue3';
import { reactive } from 'vue';

export function useFilters(initialFilters = {}) {
    const filters = reactive({
        status: initialFilters.status || 'all',
        project_id: initialFilters.project_id || null,
        sort: initialFilters.sort || 'created_at',
        order: initialFilters.order || 'desc',
    });

    const updateFilters = (newFilters) => {
        Object.assign(filters, newFilters);
        applyFilters();
    };

    const resetFilters = () => {
        filters.status = 'all';
        filters.project_id = null;
        filters.sort = 'created_at';
        filters.order = 'desc';
        applyFilters();
    };

    const applyFilters = () => {
        const query = {};

        if (filters.status && filters.status !== 'all') {
            query.status = filters.status;
        }

        if (filters.project_id) {
            query.project_id = filters.project_id;
        }

        if (filters.sort) {
            query.sort = filters.sort;
        }

        if (filters.order) {
            query.order = filters.order;
        }

        const page = usePage();
        router.get(page.url, query, {
            preserveState: true,
            replace: true,
        });
    };

    return {
        filters,
        updateFilters,
        resetFilters,
        applyFilters,
    };
}
