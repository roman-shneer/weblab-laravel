<script setup lang="ts">
import NewForm from '../components/Experiments/NewForm.vue';
import SearchForm from '../components/Experiments/SearchForm.vue';
import Header from '../components/Header.vue';

import axiosPro from '../libraries/axiosPro';
import {renderDate, renderTime} from '../libraries/myDate';

</script>
<script lang="ts">
import {downloadData, importData} from '../libraries/myData.ts';
export default {
    props:['statuses','role','auth'],
 
    data() {        
        return {
            max_id: 0,
            items: [] as Array<{ id: number;[key: string]: any }>,
            subitems: [] as any,
            searchFormAttributes: {
                exp_number: '',
                title: '',
                date: '',
                status: '1',
                source: '',
            },
            message: '',
            flashMessage: '',
            showForm: false,
            editItem: {},
            editSubitemId: 0,
            showDescription:0,
            showImport:false,
        };
    },
    methods: {

        renderStatus(status: number) {
            const statusObj=this.statuses.find((s:any)=>s.value==status);
            if (statusObj!=undefined) {
                return statusObj.text;
            } else {
                return "unknow " + status;
            }
        },

        setItems(items: any) {
            this.items = items;
        },

        setMax(maxnum: number) {
            this.max_id = maxnum;
        },

        closeForm() {
            this.editItem = {};
            this.subitems = [];
            this.showForm = false;
        },

        saveForm(args: any) {
            const params = Object.assign({}, args);           
            axiosPro.post('/task', params, () => {
                this.closeForm();
                this.search();
            });
        },

       

        editItemForm(exp_number: number, subitem_id: number = 0) {
            axiosPro.get('/tasks', { exp_number: exp_number }, (response: any) => {
                
                this.editItem = response.data.items[0];
                this.editSubitemId = subitem_id;
                this.subitems = response.data.items;
                this.showForm = true;


            });
        },

        addNewForm() {
          
            this.editItem = {
                exp_number: this.max_id,
                title: '',
                description: '',
                datetime: renderDate() + ' ' + renderTime(),
                source: 0,
                status: 0
            }
            this.showForm = true
        },

        setDate(datetime: string) {
            this.searchFormAttributes.date = renderDate(datetime);
        },

        setStatus(status: string) {
            this.searchFormAttributes.status = status;
        },

        setId(exp_number: string) {
            this.searchFormAttributes.exp_number = exp_number;
        },

        setName(evt: any) {
           
            this.searchFormAttributes.title = evt.target.innerText;
            
        },

        setSource(source: string) {
            this.searchFormAttributes.source = source;
        },

        search() {
            const args = this.searchFormAttributes;
            if (args.exp_number == '' && args.title == '' && args.date == '' && args.status == '' && args.source == '') {
                this.message = "Nothing to search";
            } else {
                this.message = "searching..."
            }

            const params = Object.assign({}, args);
          
            axiosPro.get('/tasks_grouped', params, (response: any) => {
                this.max_id = response.data.max_id.toString();
                this.message = "found " + response.data.items.length + " items";
                this.items = response.data.items;
            });
        },

        setFlashMessage(msg: string) {
            this.flashMessage = msg;
            setTimeout(() => {
                this.flashMessage = '';
            }, 5000)
        },
    
        cutDescription(text: string) { 
            if (text.length > 50) { 
                text = text.substring(0, 50) + '...';
            }
            return text;
        },

        handlerPrintShow(){
            const lsKey='showExperimentFor';
            const task_id=localStorage.getItem(lsKey);
            if(task_id!=null){
                  axiosPro.get('/task/'+task_id, {}, (response: any) => {
                    this.editItemForm(response.data.task.exp_number, response.data.task.id);
                    localStorage.removeItem(lsKey);                
                });
            }
        },

        exportMyData(){
            axiosPro.post('/export_tasks',{},(response: any) => {                
                downloadData("experiments",response.data);
            });
        },

        dataValidator(data:any){
            const fields=[
                'id',
                'exp_number',
                'title',
                'description',
                'source',
                'status',                           
                'created_at',
                'updated_at',
                'user_id'
            ];
            let result=true;
            for(const d of data){
                fields.forEach((field)=>{
                    if((field in d)==false){
                        result=false;
                    }
                });
            }
            if(result==false){
                this.setFlashMessage("Import failed, not all fields match");                
            }
            return result;

        },

        importMyData(evt){
            importData(evt.target.files[0], 'import_tasks', this.dataValidator, ()=>{
                this.setFlashMessage("Imported");
                this.showImport=false;   
                this.search();             
            })
        },

        dropAll(){
            if(confirm("Confirm to delete all")){
                axiosPro.delete('/api/tasks_delete_all',{},(response: any) => {                
                    this.setFlashMessage("Deleted");
                    this.search();
                });
            }
        }

    },

    components: {
      
        Header,
        NewForm,
        SearchForm
    },

    mounted() {
        this.search();
        this.handlerPrintShow();       
    }
}
</script>
<template>
    <Header title="WebLab - Experiments" :role="role" :auth="auth"></Header>
    <div v-if="flashMessage.length > 0" class="flashMessage">{{ flashMessage }}</div>
    <div class="items-list">
        <div style="text-align:right">
            <a href="/tips_experiments" class="link">How its works?</a>
        </div>
        <SearchForm :statuses="statuses" :searchFormAttributes="searchFormAttributes" @search="search" />         
        <NewForm :editItem="editItem" :editSubitemId="editSubitemId" :subitems="subitems" :statuses="statuses" v-if="showForm" @closeForm="closeForm"
            @search="search" @saveForm="saveForm" />
        <br />
        <div class="middle-box">                        
            <div style="margin-top:10px;">
                <button class="btn" @click="exportMyData">Export</button>
                <button class="btn" @click="showImport=!showImport">Import</button>
                <input type="file" v-if="showImport" @change="importMyData"/>
                <button class="btn" @click="dropAll">Drop all</button>
                <button @click="addNewForm" class="btn new_btn">New experiment (Next Exp. Id: {{ max_id }})</button>
            </div>
            <div class="middle-btn-box">
                <span class="message">{{ message }}</span>                                    
            </div>
            <div class="table-headers">
                <div class="table-cell">#</div>
                <div class="table-cell">Date</div>
                <div class="table-cell">Title</div>
                <div class="table-cell">Source</div>
                <div class="table-cell">Status</div>
                <div class="table-cell">&nbsp;</div>
            </div>
            <div class="table-rows">
                <div v-for="item in items" class="table-row" v-bind:key="item.id" @click="showDescription=showDescription==item.exp_number?0:item.exp_number">
                    <div class="table-content">
                        <div class="table-cell" @click="setId(item.exp_number)">{{item.exp_number}}</div>
                        <div class="table-cell"  @click="setDate(item.datetime)">{{renderDate(item.datetime, 'date')}}</div>
                        <div class="table-cell"  @click="setName">{{item.title}}</div>
                        <div class="table-cell" @click="setSource(item.source)">{{item.source}}</div>
                        <div class="table-cell"  @click="setStatus(item.status)">{{renderStatus(item.status)}}</div>
                        <div class="table-cell align-right">
                            <a href="javascript://" @click="(evt)=>{evt.stopPropagation();editItemForm(item.exp_number);}" class="clickable">
                                <span class="material-symbols-outlined">settings</span>
                                <span class="table-cell-amount">({{ item.amount }})</span>    
                            </a>
                        </div>
                    </div>
                    <div class="table-content-description" v-if="showDescription==item.exp_number">{{item.description}}</div>
                </div>            
            </div>           
        </div>        
    </div>
</template>
<style scoped>
.table-headers{
    margin-top: 10px;
    border:solid black 1px;
}
.table-rows{
    width:100%;   
}
.table-row{  
    border: solid 1px gray;        
    margin-bottom:3px;
    background:white;

}
.table-cell{
  
   padding:5px;
   display: inline-block;
   vertical-align: top;
   height: auto;
    width:10%;
}
.table-cell:nth-child(1){
   
}
.table-cell:nth-child(2){
    width:20%;
}
.table-cell:nth-child(3){
    width:20%;
}
.table-cell:nth-child(4){
    width:30%;
}
.table-cell:nth-child(5){
   
}
.table-cell:nth-child(6){
    
    vertical-align: top;
    padding:2px;
}
.table-cell-amount{
    vertical-align: top;
}
.table-content{
    width:100%; 
}
.table-content-description{
    padding:5px;
    border-top: dashed gray 1px;  
    color:gray;  
}

.message{
    float:left;
    margin-left:15px;
}
.new_btn{
    float:right;
   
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
    z-index: 1;
}

.items-list {
    position: absolute;
    top:50px;
    width:100%;
}
.middle-box{
    width:800px;
    margin:0 auto;
}

.clickable {
    color: blue;
}

.align-right {
    text-align: right;
}
.middle-btn-box{
    height: 25px;
}
@media only screen and (max-width: 600px) {
    .table-headers{
        margin-top: 30px;        
    }
    .new_btn,.message{
        margin:0;
    }    
    .middle-box{
        width:100%;
    }
    #list-table {
        font-size: 100%;
        width: 100%;
    }
    .mobile-hide{
        display: none;
    }

    .table-cell{
        font-size: 12px;
    }
    .table-cell:nth-child(1){
        width:10%;
    }
    .table-cell:nth-child(2){
        width:25%;
        
    }
    .table-cell:nth-child(3){
        width:15%;
    }
    .table-cell:nth-child(4){
        width:20%;
    }
    .table-cell:nth-child(5){        
        width:15%;
    }
    .table-cell:nth-child(6){
        width:15%;
    }
        
}
</style>