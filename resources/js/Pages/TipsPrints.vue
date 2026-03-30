<script setup lang="ts">
import Header from '../components/Header.vue';
import editForm from '../components/Prints/editForm.vue';
import SearchForm from '../components/Prints/searchForm.vue';
</script>
<script lang="ts">

import { driver } from "driver.js";
import "driver.js/dist/driver.css";

export default {
    props:['role','auth'],
    data(){
        console.log(this.role);
        return {
            editItem:{
                exp_number:1,
                title:'APE',

            },
            quota:{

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
                { element: '.form-input[name="exp_number"]', popover: { title: 'ID of print', description: 'Should be number which you stick on the print before storage', side: side, align: 'start' }},
                { element: '.form-input[name="title"]', popover: { title: 'Title of variacy', description: 'Just add here short code of variacy, ', side: side, align: 'start' }},
                { element: '.form-input[name="description"]', popover: { title: 'Description', description: 'Type here what you need, peculiar properties of strain', side: side, align: 'start' }},
                { element: '.form-input[name="photo"]', popover: { title: 'Photo', description: 'Add image - how resultat looks, its will help to determine changes of genetics, recommended not to keep photo on phone', side: side, align: 'start' }},
                { element: '.form-input[name="parents"]', popover: { title: 'Parents', description: 'Its used for creating genetic tree', side: side, align: 'start' }},
                { element: '.search-form', popover: { title: 'Filter', description: 'Then you can search prints after clicking on "Filter by"', side: side, align: 'start' }},
                
                { popover: { title: 'Happy Growing', description: 'Finally you can Export all to your computer or phone, Drop all, in case you dont want to keep data in system, and next time you can import the list back to system - the images will be exported/imported too.' } }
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
      document.querySelector('.filter-header .link').click();
    }
}
</script>
<template>
    <Header title="WebLab" :role="role" :auth="auth"></Header>
    <div class="main-div">
        
        <div class="sub-div tips">
            <h1 class="h1">How to use `Prints`?</h1>

            
            <p><b>How to add new print:</b> after clicking on  <b>Add new print (1)</b> or <b>edit</b> you will see form:</p>
            <div>
                <button @click="startTour" class="btn">Start tour</button>
            </div>
            <editForm :editItem="editItem" @cancel-edit="" @fetchPrints="" @getUserQuota="" @getExpNumber="" :quota="quota"/>
            <br/>            
            <SearchForm></SearchForm>
            <br/>            
            <p>Have fun</p>
            <br/>
            <div>
                <a href="/" class="btn">Back</a>
                <a href="/prints" class="btn" v-if="auth">Go to Prints</a>
                <a href="/#login" class="btn" v-if="!auth">Go to Prints</a>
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

.tips .new-form{
    position:relative!important;
    left:0!important;
    top:0!important;
    width:auto!important;
}
.tips .edit-btn{
    display:none!important;
}
.tips .form-input, .tips .filter-form .btn{
    pointer-events: none!important; /* Элемент "прозрачен" для кликов */
    opacity: 0.5!important;         /* Визуальный эффект */
    cursor: not-allowed!important;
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