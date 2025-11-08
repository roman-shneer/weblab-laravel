<script setup lang="ts">
import Header from '../components/Header.vue';
import itemsList from '../components/Prints/itemsList.vue';
import editForm from '../components/Prints/editForm.vue';
import axiosPro from '../libraries/axiosPro';
import {divId, removeLines} from '../libraries/lines';
</script>
<template>
   <Header title="WebLab - Prints"></Header>
   
   <div class="prints-container">
    <button @click="showForm = true" class="btn">Add New Print</button>
    <span style="display:inline-box;float:right;">
        <button class="btn" @click="exportData">Export</button>
        <button class="btn" @click="importInputShow=!importInputShow">Import</button>
        <input type="file" v-if="importInputShow" @change="importData"/>
        <button class="btn" @click="dropAll">Drop All</button>
    </span>
    
    <hr/>
    <editForm v-if="showForm" :editItem="editItem" @cancel-edit="showForm = false" @fetchPrints="fetchPrints" :key="componentFormKey"></editForm>
    <div class="tree-box">
    <itemsList v-if="items.length>0" :items="items" :key="componentKey" @edit-item="onEditItem" :theParent="0" ></itemsList>
    </div>
   </div>
       
</template>

<script lang="ts">
import {useTemplateRef} from 'vue';
export default {
    
    data() {
        
        return {
            showForm:false,
            editItem:{},
            items: [] as Array<{ id: number;[key: string]: any }>,            
            componentKey: 0,
            componentFormKey:0,            
            importInputShow:false,
        }
    },



    mounted() {
        this.fetchPrints();      
        this.handlerExperimentCreate();  
        
    },

    watch:{
        items(newValue, oldValue){
            console.log('watch',newValue);
            if(newValue.length>0){
                this.handlerExperimentShow();     
            }
        }
    },

    methods: {
        
        fetchPrints() {

            axiosPro.get('/get_prints', {}, (response) => { 
                removeLines();               
                this.items = response.data;
                this.componentKey++;                
            });
        },
        importData(evt){
          
            const file = evt.target.files[0];
            const reader = new FileReader();
            reader.onload = (e: any) => {               
                const data=JSON.parse(e.target.result);
                //TODO!!! need save to DB
                axiosPro.post('/import_prints',{items:data},(response)=>{
                    this.fetchPrints();
                });

                this.importInputShow=false;
               
            };
            reader.readAsText(file);   
        },
        exportData(){
            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');
            const items=[];           
            for(const itemOrig of this.items){
                const item=Object.assign({},itemOrig);

                const itemDiv=document.getElementById(divId(item.id));
                const image=itemDiv.querySelector('.item-photo');
                console.log(image);
                canvas.width = image.naturalWidth;
                canvas.height = image.naturalHeight;
                context.drawImage(image, 0, 0);                
                const u=new URL(image.src)
                const fileName=u.pathname.split('/').pop();
                const ext=fileName.split('.').pop();

                const base64ImageUrl = canvas.toDataURL(`image/${ext}`);                
                item.photo=base64ImageUrl;
                items.push(item);
            }
            const dateStr = new Date().toISOString().substr(0, 10);
           
            const content=JSON.stringify(items);
            // Step 3: Create a Blob from the JSON string
            const blob = new Blob([content], { type: "application/json" });

            // Step 4: Create a URL for the Blob
            const url = URL.createObjectURL(blob);

            // Step 5: Create a temporary anchor element
            const a = document.createElement('a');
            a.href = url;
            a.download = `prints-backup-${dateStr}.json`; // Specify the name of the file

            // Step 6: Append to DOM and trigger the download
            document.body.appendChild(a);
            a.click();

            // Step 7: Clean up
            document.body.removeChild(a);
            URL.revokeObjectURL(url); // Free up memory
        },

        dropAll(){
            if(confirm("Are you sure you want to delete all prints? This action cannot be undone.")){
                axiosPro.post('/print_delete_all',{id:0},(response)=>{
                    this.fetchPrints();
                });
            }
        },

        onEditItem(id:number, parent:number=0) {           
            if(id>0){
                this.editItem = this.items.find(item => item.id === id);
            }else{
                this.editItem = {
                    id:0,
                    title:'',
                    description:'',
                    parents:parent,
                    date:new Date().toISOString().substr(0,10),
                    photo:'',
                    task_id:0,
                };
            }
            this.componentFormKey++;        
            this.showForm = true;
        },

        handlerExperimentCreate(){
            const lsKey='createPrintFor';
            const task_id=localStorage.getItem(lsKey);
            if(task_id!=null){
                  axiosPro.get(`/task/${task_id}`,{},(response)=>{
                    const task=response.data.task;
                    this.editItem={
                        id:0,
                        title:task.title+' ('+task.exp_number+')',
                        description:task.description,
                        task_id:task.id,
                        date:new Date().toISOString().substr(0,10),
                    };
                    this.showForm=true;

                localStorage.removeItem(lsKey);
                });

            }
        },
        handlerExperimentShow(){
            const lsKey='showPrintFor';
            const print_id=localStorage.getItem(lsKey);
             if(print_id!=null){
                this.onEditItem(parseInt(print_id));
                localStorage.removeItem(lsKey);                
            }
        }

       
    }
}
</script>
<style scoped>
.prints-container {
    padding: 20px;
    margin-top: 30px;
  
}   
.btn {
    background: #4CAF50;
    /* Green */
    border: none;
    color: white;
    padding: 3px 15px;
    border-radius: 5px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;
    box-shadow: 1px 1px 5px #888888;
}
.middle-box{
    width:60vw;
    margin:0 auto;
}
</style>
<style>
.connect-line{
    background:green;
    z-index:9999;
    position:absolute;
}
.tree-box{
    position:relative;
    overflow-x:auto;
}

@media only screen and (max-width: 600px) {  
    #app .prints-container {
        padding: 10px;
        margin-top: 40px;
    }
    #app .btn{
        font-size:14px;
    }
  
}
</style>