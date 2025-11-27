import axiosPro from "./axiosPro";
export function downloadData(title:string, items: any) { 
    const dateStr = new Date().toISOString().substr(0, 10);
        
    const content=JSON.stringify(items);
    // Step 3: Create a Blob from the JSON string
    const blob = new Blob([content], { type: "application/json" });

    // Step 4: Create a URL for the Blob
    const url = URL.createObjectURL(blob);

    // Step 5: Create a temporary anchor element
    const a = document.createElement('a');
    a.href = url;
    a.download = `${title}-backup-${dateStr}.json`; // Specify the name of the file

    // Step 6: Append to DOM and trigger the download
    document.body.appendChild(a);
    a.click();

    // Step 7: Clean up
    document.body.removeChild(a);
    URL.revokeObjectURL(url); // Free up memory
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
