<script setup lang="ts">
import Header from '../components/Header.vue';
import itemsList from '../components/Prints/itemsList.vue';
import editForm from '../components/Prints/editForm.vue';
import SearchForm from '../components/Prints/searchForm.vue';
import axiosPro from '../libraries/axiosPro';
import {divId, removeLines} from '../libraries/lines';
</script>
<template>
   <Header title="WebLab - Prints" :role="role" :auth="auth"></Header>
   <div v-if="flashMessage.length > 0" class="flashMessage">{{ flashMessage }}</div>
   <div class="prints-container">   
    <div>
        <label class="quota-label">Disc usage:</label>
        <span class="quota-graph">
            <div class="quota-graph-legends" :style="`width:${quotaWidth}%;`">
                <span>0mb</span>
                <span>{{quota.quota}}mb</span>
            </div>
            <div style="border:solid black 1px">
                <div class="quota-graph-line" :style="`width:${quotaUsedWidth}%;`"></div>                
            </div>
            <div class="quota-graph-text" :style="`width:${quotaUsedWidth}%;`">{{quota.used}}mb</div>
        </span>
    </div>
    <div style="text-align:right">
        <a href="/tips_prints" class="link">How its works?</a>
    </div>
    <SearchForm @filterPrints="filterPrints"/>
    <div class="btn-box" v-if="max_id>0">                
        <button class="btn" @click="exportData">Export</button>
        <button class="btn" @click="initImport">Import</button>
        <input type="file" @change="importMyData" ref="importInput" style="display:none;"/>
        <button class="btn" @click="dropAll">Drop All</button>
        <button @click="addNewPrint" class="btn new_btn">Add New Print ({{max_id}})</button>        
    </div>  
    <hr/>   
    <div v-if="error!=null">{{error}}</div>           
    <editForm v-if="showForm" :editItem="editItem" @cancel-edit="showForm = false" @fetchPrints="fetchPrints" @getUserQuota="getUserQuota" @getExpNumber="getExpNumber" :key="componentFormKey" :quota="quota"/>
    <div class="tree-box-container">
        <div class="tree-box">
            <itemsList v-if="items.length>0" :items="filterItems(items)" :key="componentKey" @edit-item="onEditItem" :theParent="0" ></itemsList>
        </div>
    </div>
   </div>
       
</template>

<script lang="ts">
import {downloadData, importData} from '../libraries/myData.ts';

export default {
    props:['error',"role","auth"],
    data() {
       
        return {
            showForm:false,
            editItem:{},
            items: [] as Array<{ id: number;[key: string]: any }>,  
            itemsToShow:[] as Array<{ id: number;[key: string]: any }>,  
            filter:{
                exp_number:'',
                title:'',
                date:'',
                task_id:''
            },
            componentKey: 0,
            componentFormKey:0,            
            importInputShow:false,
            quota:{
                used:0,
                quota:10
            },
            quotaUsedWidth:0,
            quotaWidth:100,
            flashMessage:'',
            max_id:0
        }
    },



    mounted() {
        this.fetchPrints();      
        this.getUserQuota();
        this.getExpNumber();
        this.handlerExperimentCreate();  
        
    },

    watch:{
        items(newValue, oldValue){          
            if(newValue.length>0){
                this.handlerExperimentShow();     
            }
        }
    },

    methods: {


        addNewPrint(){

            this.editItem={exp_number:this.max_id};
            this.showForm=true;
        },

        filterItems(items){
           console.log("FilterItems", this.filter);
            let newItems=items.values().toArray();
            ['exp_number','title','date','task_id'].forEach((fname)=>{
                if(this.filter[fname]!=''){
                newItems=newItems.filter((s)=>s[fname]==this.filter[fname]);
                }
            });
            return newItems;
        },

        filterPrints(params){
            removeLines();   
           
            this.filter=params;
            this.componentKey++;            
        },

        setFlashMessage(msg: string) {
            this.flashMessage = msg;
            setTimeout(() => {
                this.flashMessage = '';
            }, 5000)
        },

        getExpNumber(){
            
            axiosPro.get('/get_exp_number', {}, (response) => { 
                this.max_id=response.data.exp_number;
            });
        },

        getUserQuota(){
            axiosPro.get('/get_quota', {}, (response) => { 
                this.quota=response.data;                               
                this.quotaUsedWidth=this.quota.used*100/this.quota.quota;              
                if(this.quotaUsedWidth>100){
                    this.quotaUsedWidth=100;
                    this.quotaWidth=this.quota.quota*100/this.quota.used;
                }               
            });
        },

        fetchPrints() {

            axiosPro.get('/get_prints', {}, (response) => { 
                removeLines();               
                this.items = response.data;
                this.componentKey++;                
            });
        },

        dataValidator(data:any){
            const fields=[
                'id',
                'title',
                'description',
                'date',
                'parents',
                'photo',              
                'task_id',
                'user_id'
            ];
            let result=true;
            for(const d of data){
                fields.forEach((field)=>{
                    if((field in d)==false){
                        console.log(field,d);
                        result=false;
                    }
                });
            }
            if(result==false){
                this.setFlashMessage("Import failed, not all fields match");
            }
            return result;
        },

        initImport(){
            this.importInputShow=!this.importInputShow;
            this.$refs.importInput.click();            
        },

        importMyData(evt:any){
            importData(evt.target.files[0],'import_prints',this.dataValidator,(response)=>{                
                this.setFlashMessage(`Total:${response.total}, Imported: ${response.imported}, Updated: ${response.updated}, Skipped: ${response.skipped}, SkippedQuota: ${response.skippedQuota}`);
                this.fetchPrints();
                this.getUserQuota();
                this.importInputShow=false;
            });
            
        },

        exportData(){           
            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');
            const items=[];           
            for(const itemOrig of this.items){
                const item=Object.assign({},itemOrig);

                const itemDiv=document.getElementById(divId(item.id));
                const image=itemDiv.querySelector('.item-photo');
              
                canvas.width = image.naturalWidth;
                canvas.height = image.naturalHeight;
                context.drawImage(image, 0, 0);                
                const u=new URL(image.src);
                const fileName=u.pathname.split('/').pop();
                const ext=fileName.split('.').pop();                     
                item.photo=canvas.toDataURL(`image/${ext}`);                
                console.log(item);
                items.push(item);
            }

            downloadData("prints",items);
        },

        dropAll(){
            if(confirm("Are you sure you want to delete all prints? This action cannot be undone.")){
                axiosPro.post('/api/print_delete_all',{id:0},()=>{
                    this.fetchPrints();
                    this.getUserQuota();
                });
            }
        },

        onEditItem(id:number, parent:number=0) {      
           
            if(id!=0){
                this.editItem = this.items.find(item => item.id === id);
                 console.log('editItem',id,this.editItem);     
            }else{
                this.editItem = {
                    id:0,
                    title:'',
                    description:'',
                    parents:parent,
                    date:new Date().toISOString().substr(0,10),
                    photo:'',
                    task_id:0,
                    exp_number:this.max_id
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
.new_btn{
    float:right;
}
.prints-container {
    padding: 20px;
    margin-top: 30px;
  
}   

.middle-box{
    width:60vw;
    margin:0 auto;
}
.flashMessage {
    border: solid red 1px;
    padding: 1em;
    position: fixed;
    top: 50%;
    transform: translate(-50%, -50%);
    left: 50%;
    background: brown;
    color: white;
    font-weight: bold;
    border-radius: 1em;
    box-shadow: 1px 1px 5px #888888;
    z-index: 99999;
}

</style>
<style>
.connect-line{
    background:green;
    z-index:9999;
    position:absolute;
}
.tree-box{    
    overflow-x:auto;
    position:relative;    
    padding-bottom:50px;
}
.quota-label{
    display:inline-block;
    width:10%;
    vertical-align: top;
    padding-top: 10px;
}
.quota-graph{
    display:inline-block;
    width:90%;
}
.quota-graph-line{
    display:block;
    background:blue;
    height:5px;
    max-width:100%;
}
.quota-graph-text{
    text-align:right;
    color:red;
}
.quota-graph-legends{
    height:22px;
    border:solid black 1px;
}
.quota-graph-legends span:first-child{
    float:left;
}
.quota-graph-legends span:last-child{
    float:right;
}
@media only screen and (max-width: 600px) {  
    #app .prints-container {
        padding: 10px;
        margin-top: 40px;
    }
    #app .btn{
        font-size:14px;
    }
    .btn-box{
        display:flex;
    }
}
</style>