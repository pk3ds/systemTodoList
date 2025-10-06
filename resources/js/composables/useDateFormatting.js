import { format, formatDistance, isPast } from 'date-fns';

export function useDateFormatting() {
    const formatDate = (date) => {
        if (!date) return null;
        return format(new Date(date), 'MMM dd, yyyy');
    };

    const formatDateRelative = (date) => {
        if (!date) return null;
        return formatDistance(new Date(date), new Date(), { addSuffix: true });
    };

    const isOverdue = (date, status) => {
        if (!date || status === 'done') return false;
        return isPast(new Date(date));
    };

    const getDaysRemaining = (date) => {
        if (!date) return null;
        const days = Math.ceil(
            (new Date(date) - new Date()) / (1000 * 60 * 60 * 24),
        );
        return days;
    };

    return {
        formatDate,
        formatDateRelative,
        isOverdue,
        getDaysRemaining,
    };
}
