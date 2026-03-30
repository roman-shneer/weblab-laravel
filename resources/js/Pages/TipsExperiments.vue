<script setup lang="ts">
import Header from '../components/Header.vue';
import NewForm from '../components/Experiments/NewForm.vue';
import SearchForm from '../components/Experiments/SearchForm.vue';
</script>
<script lang="ts">

import { driver } from "driver.js";
import "driver.js/dist/driver.css";

export default {
    props:['role','statuses','auth'],
    data(){
        console.log(this.role);
        return {
            editItem:{
                exp_number:1,
                title:'APE',
                status:1
            },
            subitems:[
                {
                    id:5,
                    exp_number:1,
                    title:'APE',
                    description:'Terminated container',
                    status:4,
                    created_at:'2025-03-07 11:00:00.000+00:00',
                    prints:[],
                },
                {
                    id:4,
                    exp_number:1,
                    title:'APE',
                    description:'Contamination found and tried to cure',
                    status:2,
                    created_at:'2025-02-15 11:00:00.000+00:00',
                    prints:[],
                },
                {
                    id:3,
                    exp_number:1,
                    title:'APE',
                    description:'Inoculated',
                    status:1,
                    created_at:'2025-02-01 11:00:00.000+00:00',
                    prints:[],
                },
                {
                    id:2,
                    exp_number:1,
                    title:'GT',
                    description:'Success',
                    status:6,
                    created_at:'2025-01-07 11:00:00.000+00:00',
                    prints:[],
                },               
                {
                    id:1,
                    exp_number:1,
                    title:'GT',
                    description:'Inoculated',
                    status:1,
                    created_at:'2025-01-01 11:00:00.000+00:00',
                    prints:[],
                },
            ],
            searchFormAttributes:{

            }
        };
    },
    methods:{
        startTour(){
            const isSmallScreen = window.matchMedia("(max-width: 768px)").matches;
            const side=isSmallScreen?"bottom":"left";
            const driverObj = driver({
            showProgress: true,
            steps: [
                { element: '.input[name="exp_number"]', popover: { title: 'ID of experiment', description: 'Should be number which you stick on the container after inoculation, all records will be grouped by this numbers', side: side, align: 'start' }},
                { element: '.input[name="title"]', popover: { title: 'Title of variacy', description: 'Just add here short code of variacy, ', side: side, align: 'start' }},
                { element: '.input[name="description"]', popover: { title: 'Description', description: 'Type here what you need, peculiar properties of strain and growing process', side: side, align: 'start' }},
                
                { element: 'select[name="status"]', popover: { title: 'Status', description: 'Add status:Inoculated - then you start growing, Terminated - if you throw out the container, Free - if you washed container, Infected Fault and Observation if first 3 will be not enought', side: side, align: 'start' }},              
                { element: '.input[name="source"]', popover: { title: 'Source', description: 'Its can be ID of another experiment or small text to explain about material (sometimes I mark just spores, liquid or dry) ', side: side, align: 'start' }},
                { element: '.subitems', popover: { title: 'History', description: 'You can see all history of experiment', side: side, align: 'start' }},
                { element: '.subitems li:nth-child(2)', popover: { title: 'History', description: 'And to also to fix by clicking on sub-element, then form will be related to selected element. ', side: side, align: 'start' }},
                { element: '.search_box', popover: { title: 'Search Form', description: 'Then you can search Experiment by different filters', side: side, align: 'start' }},
                { popover: { title: 'Happy Growing', description: 'Finally you can Export all to your computer or phone, Drop all, in case you dont want to keep data in system, and next time you can import the list back to system.' } }
                
            ]
            });

            driverObj.drive();
        },
    },

    components: {
      
        Header,
       
    },

    mounted() {
      // this.startTour();
    }
}
</script>
<template>
    <Header title="WebLab" :role="role"  :auth="auth"></Header>
    <div class="main-div">
        
        <div class="sub-div tips">
            <h1 class="h1">How to use `Experiments`?</h1>
            <p><b>How to add new print:</b> After clicking on  <b>New Experiment</b> or <b>edit</b> on exists experiment you will see form:</p>
            <div>
                <button @click="startTour" class="btn">Start tour</button>
            </div>
            <NewForm :editItem="editItem" :editSubitemId="0" :subitems="subitems" :statuses="statuses"  @closeForm=""
            @search="" @saveForm="" />
            <br />

            <p>Then you can search Experiment:</p>
            <SearchForm :statuses="statuses" :searchFormAttributes="searchFormAttributes" @search="" />
            <br/>
          
            <p>Have fun</p>
            <br/>
            <div>
                <a href="/" class="btn">Back</a>
                <a href="/experiments" class="btn" v-if="auth">Go to Experiments</a>
                <a href="/#login" class="btn" v-if="!auth">Go to Experiments</a>
            </div>
            <br/>
        </div>               
    </div>    
    
   
</template>
<style>

body {
    padding: 0;
    margin: 0;
    background-color: #f2f2f2;
}

.tips #edit-form{
    position:relative!important;
    left:0!important;
    top:0!important;
    width:auto!important;
    height:auto!important;
}
.tips .edit-btn, .tips .dark-layer{
    display:none!important;
}
.tips .input, .tips #edit-form .btn{
    pointer-events: none!important; 
    opacity: 0.5!important;        
    cursor: not-allowed!important;
}
.tips .overfloweble{
    height:auto!important;
}
.tips .search_box .search-cell{
    display:block!important;
    text-align: left!important;
    margin-right: 0!important;
    margin-bottom: 5px!important;
}
.tips .search_box .search-cell label{
    width: 20%;
    margin-left: 5%;
    display: inline-block;
}
.tips .search_box .search-cell input{
    width: 60%;    
    display: inline-block;
}
</style>
<style scoped>

.main-div{
    margin: 100px auto 0 auto;
    border:solid black 1px;
    top:0;
    width:1200px;
    display:flex; 
    justify-content: space-around;
}
.sub-div{
    width:50%;
    margin:10px;
    padding:20px;
    border:solid gray 1px;
}
.sub-div h2 a{
    text-decoration: none;
    color: black;
    font-weight: bold;
}
@media only screen and (max-width: 600px) {
    .main-div{
        width:100%;
        flex-direction: column;
        margin-top:80px;
    }
    .sub-div{
        width:100%;
        margin:10px auto;
    }

}
</style>