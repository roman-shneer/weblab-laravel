import axiosPro from "./axiosPro";
export function downloadData(title:string, items: any) { 
    const dateStr = new Date().toISOString().substr(0, 10);
        
    const content=JSON.stringify(items);
    const blob = new Blob([content], { type: "application/json" });

    const url = URL.createObjectURL(blob);

    const a = document.createElement('a');
    a.href = url;
    a.download = `${title}-backup-${dateStr}.json`;

    document.body.appendChild(a);
    a.click();

    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}

export function importData(file: File, apiPoint:string, validator:Function, callback:Function) {         
    const reader = new FileReader();
    reader.onload = (e: any) => {
        const data = JSON.parse(e.target.result);        
        if (validator(data)) {
            axiosPro.post(`/${apiPoint}`, { items: data }, (response:any) => {
                callback(response.data)
            });
        } else { 
            return "Wrong data";
        }
    };
    if (file != null) { 
        reader.readAsText(file);   
    }
    
}
