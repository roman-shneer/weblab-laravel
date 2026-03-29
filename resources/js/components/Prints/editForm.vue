<script setup lang="ts">


import axiosPro from '../../libraries/axiosPro';

</script>
<template>
    
    <div className="new-form">       
        <div v-if="errorMessage!=null" class="error-msg">{{errorMessage}}</div>
        <div>{{id}}</div> 
        <div>
            <label>ID</label>
            <input type="text" name="exp_number" v-model="exp_number" class="form-input" placeholder="Enter Id"/>               
        </div>
        <div>
            <label>Title</label>
            <input type="text" name="title" v-model="title" class="form-input" placeholder="Enter Title"/>               
        </div>
        <div>
            <label>Description</label>
            <textarea name="description" v-model="description" class="form-input" placeholder="Enter Description"></textarea>
        </div>
        <div>
            <label>Date</label>
            <input type="date" name="date" v-model="date" class="form-input" placeholder="Enter Date"/>
        </div>
        <div>
            <label>Photo</label>
            <input type="file" name="photo" @change="preloadPhoto"  class="form-input" placeholder="Upload Photo" v-if="quotaReached==false"/>
            <div v-if="quotaReached" class="quota-reached">Quota reached</div>
            <canvas id="photo-canvas" width="200" height="200"/>
        </div>
        <div>
            <label>Parent</label>
            <input type="text" name="parents" v-model="parents" class="form-input"  />
        </div>
        <div class="buttons-div">
            <button @click="save" className="edit-btn">Save</button>
            <button @click="deleteItem" className='edit-btn red' v-if="id!=0">Delete</button>
            <button @click="cancel" className='edit-btn gray'>Cancel</button>
        </div>

    </div>
</template>
<script lang="ts">
let canvas;

export default {
    props: ['editItem','quota'],
    data() {
        const editItem = this.editItem || {};
        console.log("editForm.vue editItem:",editItem);
        return {
            title:editItem.title || '',
            description:editItem.description || '',
            date:editItem.date || new Date().toISOString().substr(0,10),
            photo:editItem.photo || '',
            photoLoaded:false,
            parents:editItem.parents || 0,
            id:editItem.id || 0,
            exp_number:editItem.exp_number||0,
            task_id:editItem.task_id || 0,
            errorMessage:null,
            quotaReached:this.quota.used>this.quota.quota
        }
    },
    
    mounted(){
        canvas= document.getElementById('photo-canvas') as HTMLCanvasElement;     
        if(this.photo.length>0){
            this.loadPhoto(this.photo);
        }
    },
     watch:{
        errorMessage(newValue, oldValue){ 
            if(newValue!=null){
                setTimeout(() => {                   
                   this.errorMessage=null;
                }, 2000);
            }
        }
    },
    methods: {

        canvasAddImage(img, canvas){
            
            const ratio=img.width/img.height;
            const ctx=canvas.getContext('2d');
            if(img.width>img.height){                
                canvas.height=canvas.width/ratio;
            }else{
                canvas.width=canvas.height*ratio;
            } 
            ctx.clearRect(0,0,canvas.width,canvas.height);
            ctx.drawImage(img,0,0,canvas.width,canvas.height);  
        },

        loadPhoto(src:string){        
            const img= new Image();
            img.onload=()=>{
                this.canvasAddImage(img,canvas);                                  
            };
            img.src = src;
            this.photoLoaded=true;
        },  

        preloadPhoto(event: any) {           
            const file = event.target.files[0];
            const reader = new FileReader();
            reader.onload = (e: any) => {
                this.loadPhoto(e.target.result);                
            };
            reader.readAsDataURL(file);
        },

        getImageDataUrl(){
            return canvas.toDataURL('image/png');
        },

        save() {
            
            const itemData = {
                id: this.id,
                title: this.title,
                description: this.description,
                date: this.date,
                photo: this.getImageDataUrl(),
                parents: this.parents,
                task_id:this.task_id,
                exp_number:this.exp_number,
            };
           if(this.validate(itemData)===false){
                return;
            }
            axiosPro.post('/print_save', itemData, (response) => {                 
                this.$emit('cancel-edit');
                this.$emit('fetchPrints');             
                this.$emit('getUserQuota');    
                this.$emit('getExpNumber'); 
            });
            
        },
        validate(itemData){             
            if(itemData.title.length==0){
                this.errorMessage="Title required";
                return false;
            }
            if(this.photoLoaded==false){                
                this.errorMessage="Photo required";
                return false;
            }
            const finalSize=parseFloat(this.quota.used)+itemData.photo.length/(1024*1024);
            if(finalSize>this.quota.quota){
                this.errorMessage="Upload reach quota limit";
                return false;
            }
            return true;
        },
        deleteItem() {
             axiosPro.post('/print_delete', { id: this.id }, () => {
                 this.$emit('cancel-edit');
                 this.$emit('fetchPrints');
                 this.$emit('getUserQuota');    
            });
        },
        cancel() {
            this.$emit('cancel-edit');
        }
    }
}
</script>
<style scoped>
h1{
    font-size:20px;
    font-weight:bold;
    text-align:center;
}
.new-form { 
    position:fixed;
    top:10%;
    left:30%;
    border:solid black 1px;
    padding:20px;
    z-index:99999;
    box-shadow:0px 8px 16px 0px rgba(0,0,0,0.2);
    background:white;
    border-radius:10px;
}
.form-input {
    width: 100%;
    padding: 8px;
    margin: 5px 0 15px 0;
    box-sizing: border-box;
    border: 2px solid #ccc;
    border-radius: 4px;
}
.edit-btn {
    background: #4CAF50;
    /* Green */
    border: none;
    color: white;
    padding: 5px 20px;
    border-radius: 5px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;
    box-shadow: 1px 1px 5px #888888;
}
.quota-reached{
    color:red;
    text-align:center;
    display: inline-block;
    width: 60%;
}
.red{
    background-color: #f44336;
}
.gray {
    background-color:dimgray;
}
.buttons-div {
    display:flex;
    justify-content: space-between;
}
#photo-canvas{
    margin:0 auto;   
    border:1px solid #ccc;
}
.error-msg{
    color:white;
    font-weight:bold;
    padding:20px 40px;
    background:red;
    position:fixed;
    left:38%;
    top:35%;
    border-radius:10px;
    box-shadow:0px 8px 16px 2px rgba(0,0,0,0.4);
}
@media only screen and (max-width: 600px) {      
    #app .new-form {
        left:5%;
        width:90vw;
    }
    #app #photo-canvas{
      
        width:100px;
        height:100px;
        
    }
}
</style>