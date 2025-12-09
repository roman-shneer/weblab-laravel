<script  lang="ts" setup>
import { defineEmits } from "vue";
import Navigator from '../components/Navigator.vue';
import axiosPro from '../libraries/axiosPro';

const encryptIconClass = "material-symbols-outlined encrypted";
const dataDecryptedOnClass = "green";
const dataDecryptedOffClass = "red";
</script>
<template>    
    <header>
        <div class="header-container">            
            <h1><a href="/home" >{{title}}</a></h1>  
            <span class="header-right">
                <a href="/experiments" class="reg_link">Experiments</a>&nbsp;|&nbsp;
                <a href="/prints" class="reg_link" >Prints</a>&nbsp;|&nbsp;
                <span v-if="role=='admin'">
                    <a href="/admin_users" class="reg_link" >Users</a>&nbsp;|&nbsp;
                </span>
                <a href="#" class="reg_link" @click="axiosPro.logout">Logout</a>
            </span>                  
        </div>        
    </header>
    <Navigator :encryptionStatus="encryptionStatus" v-if="showNavigator"></Navigator>
</template>
<script lang="ts">

export default {
    props: ['title','role'],
    data() {
        console.log("header", this.role);
        return {
            'showPassForm': false,
            'showNavigator': false,
           
        }
    },
    methods: {
       
    },
    components:{ 
        Navigator
    }
};
</script>
<style scoped>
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
    position:fixed;
    width:100%;
    top:0;    
    z-index: 1;
}
header .encrypted{
    float:left;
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
.red{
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