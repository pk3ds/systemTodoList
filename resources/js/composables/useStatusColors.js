export function useStatusColors() {
    const statusConfig = {
        planned: {
            label: 'Planned',
            bgColor: 'bg-blue-100',
            textColor: 'text-blue-800',
            borderColor: 'border-blue-200',
        },
        on_hold: {
            label: 'On Hold',
            bgColor: 'bg-yellow-100',
            textColor: 'text-yellow-800',
            borderColor: 'border-yellow-200',
        },
        ongoing: {
            label: 'Ongoing',
            bgColor: 'bg-green-100',
            textColor: 'text-green-800',
            borderColor: 'border-green-200',
        },
        done: {
            label: 'Done',
            bgColor: 'bg-gray-100',
            textColor: 'text-gray-800',
            borderColor: 'border-gray-200',
        },
    };

    const getStatusConfig = (status) => {
        return statusConfig[status] || statusConfig.planned;
    };

    return {
        statusConfig,
        getStatusConfig,
    };
}
