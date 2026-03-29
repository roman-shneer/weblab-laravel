<script setup lang="ts">
import Header from '../components/Header.vue';
</script>
<script lang="ts">

export default {
    props:['role'],
    data(){
        console.log(this.role);
        return {

        };
    },

    components: {
      
        Header,
       
    },

    mounted() {
       
    }
}
</script>
<template>
    <Header title="WebLab" :role="role"></Header>
    <div class="main-div">
        <div class="sub-div">
            <h2><a href="/experiments">Experiments</a></h2>
            <p>A database of your experiments (finished and current) is based on container numbering. <br/>(Containers can be reused)</p>
            <a href="/experiments" class="btn">Go to Experiments</a>           
            <a href="/tips_experiments" class="btn">How to use Experiments</a>
        </div>
        <div class="sub-div">
            <h2><a href="/prints">Prints</a></h2>
            <p>A database of your experiment results: This is a chronology of the fruits obtained and the prints taken from them.</p>
            <p>The goal is to track genetic changes over several generations.</p>
            <a href="/prints" class="btn">Go to Prints</a>
            <a href="/tips_prints" class="btn">How to use Prints</a>
        </div>
        
    </div>    
    
   
</template>
<style>
body {
    padding: 0;
    margin: 0;
    background-color: #f2f2f2;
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