<script  lang="ts" setup>
import { defineEmits } from "vue";
import Navigator from '../components/Navigator.vue';
import axiosPro from '../libraries/axiosPro';
</script>
<template>    
    <header class="header">
        <div class="header-container">            
            <h1><a href="/" >{{title}}</a></h1>  
            
            <span class="header-right" v-if="auth">
                <a href="/experiments" class="reg_link">Experiments</a>&nbsp;|&nbsp;
                <a href="/prints" class="reg_link" >Prints</a>&nbsp;|&nbsp;
                <span v-if="role=='admin'">
                    <a href="/admin_users" :class="renderClassUsers()" >Users</a>&nbsp;|&nbsp;
                </span>
                <a href="#" class="reg_link" @click="axiosPro.logout">Logout</a>                            
            </span>      
            <span class="header-right" v-if="!auth">            
                <a href="/#login" class="reg_link">Login</a>&nbsp;|&nbsp;
                <a href="/#register" class="reg_link">Register</a>
            </span>
        </div>        
    </header>
</template>
<script lang="ts">

export default {
    props: ['title','role','auth'],
    data() {
      
        return {
            'showPassForm': false,
            'showNavigator': false,
            'testMode':axiosPro.testUid.get()!=null                      
        }
    },
    methods: {
       renderClassUsers(){
            return 'reg_link'+(this.testMode?' red':'');
       }
    },
    components:{ 
        Navigator
    }
};
</script>
<style>
.h1{
    font-weight:bold;
    font-size:150%;
}


.header-right{
    display:block;
    font-size:14px;
    margin-top:5px;
}
.setting_link{
    float:right;
}
header{
    text-align: center;
    background: dimgray;
    color: white;
    width:100%;
    top:0;    
   z-index:9999;
}

.header-container{
    width:60vw;
    margin: 0 auto;
}
header h1{
    display: inline-block;
}
.left{
    text-align: left;
}
.green{
    color:lawngreen
}
body .red{
    color:red;
}
.password{
    background:white ;
    color:black;
    width:30%;
    margin-bottom:5px;
}
.reg_link{
    color:white;
    text-decoration: underline;
}
.decrypt-btn{
    background: green;
    color:white;
    padding:1px 4px;
    border-radius: 3px;
    margin-left:20px;
}

@media only screen and (max-width: 600px) {   
    .header-container{
        width:100vw;
    }
    .header-right{
        float:none;
        display:flex;
        margin-top:5px;
        justify-content: space-around;
    }
}
</style>
<style>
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
    white-space:nowrap;
}
body {
    padding: 0;
    margin: 0;
    background-color: #f2f2f2;
}

</style>