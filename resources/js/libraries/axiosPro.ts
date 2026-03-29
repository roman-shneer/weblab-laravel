import axios from 'axios';
const axiosPro = {
    get: function (url: string, params: any, callback: any) {
        params = this.management(params);
        axios
            .get(url + '?' + new URLSearchParams(params).toString())            
            .then(callback)
            .catch(error => {
                if (error.response) {
                    alert(error.response.data.message);
                }
            });
    },
    post: function (url: string, params: any, callback: any) {
        params = this.management(params);
        axios.post(url, params)
            .then(callback)
            .catch(error => {
                if (error.response) {
                    alert(error.response.data.message);
                }
            });
    },
    put: function (url: string, params: any, callback: any) {
        params = this.management(params);
        axios.put(url, params)
            .then(callback)
            .catch(error => {
                if (error.response) {
                    alert(error.response.data.message);
                }
            })
    },
    delete: function (url: string, params: any, callback: any) {
        params = this.management(params);
        axios
            .delete(url + '?' + new URLSearchParams(params).toString())
            .then(callback)
            .catch(error => {
                if (error.response) {
                    alert(error.response.data.message);
                }
            })
    },
    go: function (url: string, localStorageKey?:string, localStorageValue?:any) { 
        if(localStorageKey && localStorageValue){
            localStorage.setItem(localStorageKey, localStorageValue);
        }
        window.location.href = url;
    },    
    logout: function () { 
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
        axiosPro.post('/logout', { csrf: csrfToken }, () => { 
            this.go("/login");
        });
    },
    testUid: {
        get:()=>{ 
            return localStorage.getItem("test_user_session");
        },
        set: (uid:string) => { 
            localStorage.setItem("test_user_session", uid);
            return uid;
        },
        delete: () => { 
            localStorage.removeItem("test_user_session");
            return null;
        }
    },
    management(params: any) {                
        const uid = this.testUid.get();
        if (uid != null) { 
            params['test_user_session'] = uid;
        }      
        return params;
    }
};

export default axiosPro