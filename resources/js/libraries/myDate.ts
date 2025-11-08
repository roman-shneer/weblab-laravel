export function renderDate(datetime:string|null=null, invert:boolean=false) { 
    let date = new Date();
    if (datetime!=null) {
        date = new Date(datetime);
    }
    let day = date.getDate() < 10 ? '0' + date.getDate() : date.getDate();
    let month = (date.getMonth() + 1) < 10 ? '0' + (date.getMonth() + 1) : (date.getMonth() + 1);
    let year = date.getFullYear();
    if (invert) {
              return day + '-' + month + '-' + year;
    }
    return year + '-' + month + '-' + day;
}

export function renderTime(datetime:string|null=null)  { 
        let date = new Date();
        if (datetime!=null) {
            date = new Date(datetime);
        }
        let hours = date.getHours() < 10 ? '0' + date.getHours() : date.getHours();
        let minutes = date.getMinutes() < 10 ? '0' + date.getMinutes() : date.getMinutes();
        return hours + ':' + minutes;
}