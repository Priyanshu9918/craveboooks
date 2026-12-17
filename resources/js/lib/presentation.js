export function formatCurrency(amount, currency = 'USD') {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency,
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }).format(Number(amount ?? 0));
}

export function formatDate(value, options = { day: 'numeric', month: 'short', year: 'numeric' }) {
    if (!value) {
        return '—';
    }

    return new Intl.DateTimeFormat('en-IN', options).format(new Date(`${value}`.includes('T') ? value : `${value}T00:00:00`));
}

export function firstError(error) {
    const errors = error.response?.data?.errors;

    if (errors) {
        return Object.values(errors).flat()[0];
    }

    return error.response?.data?.message ?? 'Something went wrong. Please try again.';
}
