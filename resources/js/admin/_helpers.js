export const logout = () => {
    const form = document.getElementById('logout__form');
    if (!(form instanceof HTMLFormElement)) return;
    form.submit();
};

export const uniqid = () => {
    return Math.random().toString(36).slice(2, 10);
};

export const deepEqual = (a, b) => {
    if (a === b) return true;
    if (typeof a !== 'object' || typeof b !== 'object' || a === null || b === null) return false;

    const keysA = Object.keys(a);
    const keysB = Object.keys(b);

    if (keysA.length !== keysB.length) return false;

    for (let key of keysA) {
        if (!keysB.includes(key)) return false;
        if (!deepEqual(a[key], b[key])) return false;
    }

    return true;
};

export const deepCopy = (obj) => {
    if (obj === null || typeof obj !== 'object') {
        return obj;
    }

    const copy = Array.isArray(obj) ? [] : {};

    for (const key in obj) {
        if (obj.hasOwnProperty(key)) {
            copy[key] = deepCopy(obj[key]);
        }
    }

    return copy;
};

export const mbToBytes = (MB) => {
    return MB * 1024 * 1024;
};

export const resolveImage = (file) => {
    return new Promise((resolve) => {
        const img = new Image();
        const reader = new FileReader();

        reader.onload = (e) => {
            img.src = e.target.result;
            img.onload = () => {
                resolve(img);
            };
        };

        reader.readAsDataURL(file);
    });
};

export const ucfirst = (str) => {
    if (!str) return str;
    return str.charAt(0).toUpperCase() + str.slice(1);
};

export const debounce = (fn, wait = 500) => {
    let timeout;
    return function (...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => fn.apply(this, args), wait);
    };
};

export const isUrl = (str) => {
    try {
        new URL(str);
        return true;
    } catch (_) {
        return false;
    }
};

export const blank = (value) => {
    if (value === null) {
        return true;
    }

    if (typeof value === 'string') {
        return value.trim() === '';
    }

    if (typeof value === 'number' || typeof value === 'boolean') {
        return false;
    }

    if (value instanceof Array || typeof value === 'object' && value !== null && 'length' in value) {
        return value.length === 0;
    }

    if (value instanceof String) {
        return value.trim() === '';
    }

    return value === undefined || value === null || value === '';
};

export const adminCan = (ability) => {
    if (window.$admin.isSuperAdmin) return true;
    const abilities = String(ability).split('|');
    const permissions = window.$admin.permissions;

    for (let i = 0; i < abilities.length; i++) {
        const permission = abilities[i];
        if (permissions.includes(permission)) return true;
    }
    return false;
};

