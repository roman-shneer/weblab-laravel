<script setup lang="ts">
//import NewForm from '../components/NewForm.vue';
//import SearchForm from '../components/SearchForm.vue';
////import EncText from '../components/encText.vue';
import Header from '../components/Header.vue';

//import axiosPro from '../libraries/axiosPro';
//import Enc from "../libraries/Enc";
</script>
<script lang="ts">

export default {
   

    components: {
      
        Header,
       
    },

    mounted() {
       
    }
}
</script>
<template>
    <Header :encrypt_pass="encrypt_pass" :encryptionStatus="encryptionStatus" @setEncryptPass="setEncryptPass" title="WebLab"></Header>
    <div class="main-div">
        <div class="sub-div">
            <h2><a href="/experiments">Experiments</a></h2>
            <p>Manage your experiments, create new ones, view results and more.</p>
            <a href="/experiments" class="btn">Go to Experiments</a>
        </div>
        <div class="sub-div">
            <h2><a href="/prints">Prints</a></h2>
            <p>Manage your prints, create new ones, view results and more.</p>
            <a href="/prints" class="btn">Go to Prints</a>
        </div>
        
    </div>    
    
   
</template>
<style>
body {
    padding: 0;
    margin: 0;
    background-color: #f2f2f2;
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
        width:90%;
        margin:10px auto;
    }

}
</style>