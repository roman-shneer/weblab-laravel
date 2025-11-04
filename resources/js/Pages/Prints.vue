<script setup lang="ts">
import Header from '../components/Header.vue';
import itemsList from '../components/Prints/itemsList.vue';
import editForm from '../components/Prints/editForm.vue';
import axiosPro from '../libraries/axiosPro';
import {divId} from '../libraries/lines';
</script>
<template>
   <Header title="WebLab - Prints"></Header>
   <div class="prints-container">
    <button @click="showForm = true" class="btn">Add New Print</button>
    <button class="btn" @click="exportData">Export</button>
    <button class="btn" @click="importInputShow=!importInputShow">Import</button>
    <input type="file" v-if="importInputShow" @change="importData"/>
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
            printFor:localStorage.getItem('createPrintFor'),
            importInputShow:false,
        }
    },



    mounted() {
        this.fetchPrints();      
       
        if(this.printFor!=null){
            this.createPrintFor();            
        }
    },


    methods: {
       
        fetchPrints() {

            axiosPro.get('/get_prints', {}, (response) => {                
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
                this.items=data;               
                this.componentKey++;  
                this.importInputShow=false;
               
            };
            reader.readAsText(file);   
        },
        exportData(){
            for(const item of this.items){
                const itemDiv=document.getElementById(divId(item.id));
                const image=itemDiv.querySelector('.item-photo');
                console.log(item.id, image);
            }
            
            return;//TODO

            const content=JSON.stringify(this.items);
            // Step 3: Create a Blob from the JSON string
            const blob = new Blob([content], { type: "application/json" });

            // Step 4: Create a URL for the Blob
            const url = URL.createObjectURL(blob);

            // Step 5: Create a temporary anchor element
            const a = document.createElement('a');
            a.href = url;
            a.download = 'data.json'; // Specify the name of the file

            // Step 6: Append to DOM and trigger the download
            document.body.appendChild(a);
            a.click();

            // Step 7: Clean up
            document.body.removeChild(a);
            URL.revokeObjectURL(url); // Free up memory
        },
        createPrintFor(){
            axiosPro.get(`/task/${this.printFor}`,{},(response)=>{
                const task=response.data.task;
                this.editItem={
                    id:0,
                    title:task.title+' ('+task.exp_number+')',
                    description:task.description,
                    task_id:task.id,
                    date:new Date().toISOString().substr(0,10),
                };
                this.showForm=true;

               localStorage.removeItem('createPrintFor');
            });
        },
        onEditItem(id, parent=0) {           
            if(id>0){
                this.editItem = this.items.find(item => item.id === id);
               
                console.log("onEditItem found item", this.editItem);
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

</style>
<style>
.connect-line{
    background:green;
    z-index:9999;
    position:absolute;
}
.tree-box{
    position:relative;
}
</style>