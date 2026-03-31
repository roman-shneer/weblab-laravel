<script setup lang="ts">
import Header from '../components/Header.vue';
import Promo from '../components/Promo.vue';
import Registration from '../components/User/Registration.vue';
import Login from '../components/User/Login.vue';
</script>
<script lang="ts">

export default {
    props:['role', 'auth'],
    data(){
        console.log(this.role, this.auth);
        return {

        };
    },
    methods: {
        hightline(div:HTMLElement){
            div?.scrollIntoView({ behavior: "smooth" });
            div.style.backgroundColor="lightyellow";
            setTimeout(() => {
                div.style.backgroundColor="white";
            }, 1000);
        },
        gotoreg(){
            this.hightline(document.getElementById("register"));
            
        },
        gotologin(){
            this.hightline(document.getElementById("login"));
        }    

        
    },

    components: {
      
        Header,
        Promo,
    },

    mounted() {
       
    }
}
</script>
<template>
    <Header title="WebLab - The growers home" :role="role" :auth="auth"></Header>    
    <br/>
    <div class="definition main-div">
        <h1>Open-Source Laboratory Information Management System (LIMS) for Biological Research</h1>                
        <p>Streamline Your Biology Workflow: Open-Source Experiment Management.</p>
        <p v-if="!auth"><a @click="gotoreg" href="javascript://" class="reg_link">Free registration</a> or <a @click="gotologin" href="javascript://" class="reg_link">Sign in</a></p>
    </div>
     <Promo :auth="auth"/>
     <div class="main-div" v-if="auth">
        <div class="sub-div white-bg">
            <h1>You are logged in, let's start work</h1>
        </div>        
     </div>
     <div class="main-div" v-if="!auth">         
        <div class="sub-div white-bg" id="register">
            <Registration/>
        </div>
        <div class="sub-div white-bg" id="login">             
            <Login/>
        </div>
     </div>
     <br/>
     <br/>
</template>
<style scoped>
   
    h1{
        text-align: center;
        font-size: 150%;
    }

    
    nav a{
        padding:1em;
    }
    .reg_link{
        color:blue;
        text-decoration: underline;
    }
   
</style>