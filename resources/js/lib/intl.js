const fallbackLocale = 'en-US'
const fallbackCurrency = 'USD'

export const getLocale = (page) => {
    const appLocale = page?.props?.app?.locale

    if (typeof appLocale === 'string' && appLocale.length > 0) {
        return appLocale.replace('_', '-')
    }

    if (typeof document !== 'undefined' && document.documentElement.lang) {
        return document.documentElement.lang
    }

    if (typeof navigator !== 'undefined' && navigator.language) {
        return navigator.language
    }

    return fallbackLocale
}

export const getCurrency = (page) => page?.props?.app?.currency || fallbackCurrency

export const formatCurrency = (value, page, options = {}) => {
    const amount = Number(value ?? 0)

    return new Intl.NumberFormat(getLocale(page), {
        style: 'currency',
        currency: getCurrency(page),
        minimumFractionDigits: 2,
        ...options,
    }).format(Number.isNaN(amount) ? 0 : amount)
}

export const formatDate = (value, page, options = {}) => {
    if (!value) {
        return '-'
    }

    const date = new Date(value)

    if (Number.isNaN(date.getTime())) {
        return value
    }

    return date.toLocaleDateString(getLocale(page), {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        ...options,
    })
}
