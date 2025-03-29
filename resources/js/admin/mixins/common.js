import axios from "axios";
import toast from '../plugins/izitoast';
import { adminCan, isUrl } from "../_helpers";

export default {
    data() {
        return {
            URL_QUERY_CALLBACKS: [],
        };
    },

    mounted() {
        this.$watch(
            () => this.$route.query,
            (query) => {
                this.URL_QUERY_CALLBACKS.forEach(callback => {
                    callback(query);
                });
            },
        );
    },

    methods: {
        dataGet(obj, path, DEFAULT = undefined) {
            if (!path) return obj;
            const keys = String(path).split('.');
            return keys.reduce((result, key) => {
                return result && result.hasOwnProperty(key) ? result[key] : DEFAULT;
            }, obj);
        },

        dataSet(obj, path, value) {
            const keys = String(path).split('.');
            keys.reduce((result, key, index) => {
                if (index === keys.length - 1) {
                    result[key] = value;
                } else {
                    if (!result[key]) {
                        result[key] = isNaN(Number(keys[index + 1])) ? {} : [];
                    }
                }
                return result[key];
            }, obj);
        },

        resolveValue(value, ...args) {
            return typeof value === "function" ? value(...args) : value;
        },

        async $http(method, uri, ...args) {
            const resp = {
                data: null,
                error: null,
            };

            try {
                const { data } = await axios[method](uri, ...args);
                resp.data = data;

                if (method !== 'get' && data.message) {
                    toast.success({ message: data.message });
                }
            } catch (error) {
                if (error.status === 401) {
                    window.location.reload();
                    return;
                }

                if (error.status === 422) {
                    const validationErrors = this.dataGet(error, `response.data.errors`, {});

                    Object.values(validationErrors)
                        .flat()
                        .forEach(message => {
                            toast.error({ message });
                        });
                } else {
                    const message = this.dataGet(error, 'response.data.message');

                    if (message) {
                        toast.error({ message });
                    } else {
                        toast.error({
                            message: this.dataGet(error, 'response.statusText', ""),
                        });
                    }
                }

                resp.error = error;
            }

            return resp;
        },

        $urlQuery(key = '', DEFAULT = undefined) {
            const query = this.$route.query;
            if (key === '') return query;
            return this.dataGet(query, key, DEFAULT);
        },

        $updateUrlQuery(query = {}, with_current = false) {
            const withCurrent = with_current ? this.$route.query : {};
            this.$router.replace({ query: { ...withCurrent, ...query } });
        },

        $fetchData(callback) {
            if (typeof callback !== 'function') return;
            callback(this.$route.query);
            this.URL_QUERY_CALLBACKS.push(callback);
        },

        $refetchData(callback) {
            if (typeof callback !== 'function') return;
            callback(this.$route.query);
        },

        $resolvePagination(data) {
            const pagination = {
                current_page: 1,
                from: 0,
                to: 0,
                per_page: 10,
                total: 0,
            };

            Object.keys(pagination).forEach(key => {
                pagination[key] = this.dataGet(data, key, pagination[key]);
            });

            return pagination;
        },

        $adminCan(ability) {
            return adminCan(ability);
        },

        $admin(key = null) {
            return this.dataGet(window.$admin.user, key, '');
        },

        $fileUrl(path = '') {
            if (isUrl(path)) return path;
            return `${window.$storageUrl}/${path}`;
        },

        $hasObjPermission(obj) {
            if (obj.permission === undefined) return true;
            return this.$adminCan(obj.permission);
        },

        $isObjShow(obj, callbackArgs = []) {
            let value = false;

            if (obj.show === undefined) {
                value = true;
            } else if (typeof obj.show === "function") {
                value = obj.show(...callbackArgs, obj) === true;
            } else if (obj.show === true) {
                value = true;
            }
            return value && this.$hasObjPermission(obj);
        },
    },
}