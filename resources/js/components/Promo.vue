<script lang="ts">

export default {   
    props:['auth'], 
    data(){
        
        return {

        };
    },

    methods: {
        gotologin(){
            document.getElementById("register")?.scrollIntoView({ behavior: "smooth" });
        }
    },

    mounted() {
       
    }
}
</script>
<template>
<div class="main-div">
        <div class="sub-div white-bg">
            <h2><a href="/experiments">Experiments Registry</a></h2>
            <p>Tracks all current and finalized experiments via container numbering.</p>
            <p><i>Supports container (and container's id) reuse.</i></p>
            <p><b>Why is it worth it?</b></p>
            <br/>
            <ol style="list-style: decimal;">
                <li class="ml-15">There's little space on peters to describe the experimental conditions, the substrate used, and the experimental history.</li>
                <li class="ml-15">To ensure that the experimental details are known only to you and remain confidential.</li>
            </ol>
            <a href="/experiments" class="btn" v-if="auth">Go to Experiments</a>           
            <a href="/tips_experiments" class="btn">How to use Experiments</a>
        </div>
        <div class="sub-div white-bg">
            <h2><a href="/prints">Experimental Results Database: A chronological record of phenotypic traits and their corresponding spore prints.</a></h2>
            <p>Designed to map genetic evolution throughout multiple lifecycles</p>            
            <p><b>Why is it worth it?</b></p>
            <br/>
            <ol style="list-style: decimal;">
                <li class="ml-15">The prints offer little space for describing the genetics, the history of the experiment, and there are no photographs of the fruit.</li>
                <li class="ml-15">To trace the stability of a strain, at least eight generations are needed, which requires a lot of documentation and the need to maintain a centralized archive of genetic mutations.</li>
            </ol>
            <a href="/prints" class="btn" v-if="auth">Go to Prints</a>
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


body #app .main-div{
    margin: 0 auto 0 auto;
    border:dotted black 1px;
    top:0;
    width:1200px;
    display:flex; 
    justify-content: space-around;
    margin-bottom:10px;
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
    .main-div,body #app .main-div{
        width:100%;
        flex-direction: column;       
    }
    .sub-div{
        width:100%;
        margin:10px auto;
    }

}
.ml-15{
    margin-left: 15px;
    margin-bottom:15px;
}
</style>