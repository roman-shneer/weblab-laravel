<template>
    <span className="search-form">
        <div class="filter-header"><label @click="showForm=!showForm" class="link">Filter By</label></div>
        <div class="filter-form" v-if="showForm">
            <div>
                <label>Id</label>
                <input type="number" placeholder="id" v-model="exp_number"/>
                <span class="clr" @click="exp_number=''">+</span> 
            </div>
            <div>
                <label>Title</label>
                 <input type="text" placeholder="Title" v-model="title"/>
                 <span class="clr" @click="title=''">+</span>
            </div>
            <div>
                <label>Date</label>
                <input type="date" placeholder="Date" v-model="date"/>
                <span class="clr" @click="date=''">+</span>
            </div>
            <!--div>
                <label>Task Id</label>
                <input type="text" placeholder="Task Id" v-model="task_id"/>
                <span class="clr" @click="task_id=''">+</span>
            </div-->
            
            <div class="filter-btn-box">
                <button @click="search" class="btn">Filter</button>
            </div>
            
        </div>
        
               
        
    </span>
</template>
<script lang="ts">
export default {
    'name':'SearchForm',
    data(){
        return {
            exp_number:'',
            title:'',
            date:'',
            task_id:'',
            showForm:false
        };
    },
    methods:{
        
        search(){
            const params = {
                exp_number:this.exp_number,
                title: this.title,
                date: this.date,
                task_id:this.task_id
            };
            this.$emit('filterPrints',params);
        }
        
    }
}
</script>
<style scoped>
.filter-header{
    display:inline-block;
    padding:30px;
}
.filter-form{    
    display:inline-block;       
    z-index:9999;
    padding:10px;
}
.filter-form div{
    margin-bottom:5px;
    border-bottom:dashed gray 1px;
    padding:10px;
    display:inline-block;
}
.filter-form label{
    display:inline-block;
    width:auto;
    color:gray;
    padding-right:10px;
}
.filter-form input{
    padding:2px;
    border:solid gray 1px;
    width:65%;
    color:dimgray;    
}
.filter-form .filter-btn-box{
    text-align:right;
    padding:6px;
}
.link{
    color:blue;
    text-decoration:underline;
}
.clr{
    transform: rotate(45deg);
    display: inline-block;
    margin-left: 5px;
    cursor:pointer;
}
@media only screen and (max-width: 600px) {
    .filter-header{
        display:block;
        padding:10px;
    }
    .filter-form{
        display:block;
    }
    .filter-form div{
        display:block;
    }
    .filter-form label{
        width:22%;
        padding-right:0;
    }
    .filter-form input{
        width:50%;
    }
    .filter-form .filter-btn-box{
        border-bottom:0;
    }
}
</style>