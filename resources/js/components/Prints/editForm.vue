<script setup lang="ts">


import axiosPro from '../../libraries/axiosPro';

</script>
<template>
    <div className="new-form">
        <h1>Add new Print</h1>
        <div>
            <label>Title</label>
            <input type="text" name="title" v-model="title" class="form-input"/>
               
        </div>
        <div>
            <label>Description</label>
            <textarea name="description" v-model="description" class="form-input"></textarea>
        </div>
        <div>
            <label>Date</label>
            <input type="date" name="date" v-model="date" class="form-input" />
        </div>
        <div>
            <label>Photo</label>
            <input type="file" name="photo" @change="preloadPhoto"  class="form-input" />
            <img v-if="photo" :src="photo" alt="Your print" style="max-height:200px;"/>

        </div>
        <div>
            <label>Parent</label>
            <input type="number" name="parents" v-model="parents" class="form-input"  />
        </div>
        <div class="buttons-div">
            <button @click="save" className="edit-btn">Save</button>
            <button @click="deleteItem" className='edit-btn red'>Delete</button>
            <button @click="cancel" className='edit-btn gray'>Cancel</button>
        </div>

    </div>
</template>
<script lang="ts">
export default {
    props: ['editItem'],
    data() {
        const editItem = this.editItem || {};
        return {
            title:editItem.title || '',
            description:editItem.description || '',
            date:editItem.date || new Date().toISOString().substr(0,10),
            photo:editItem.photo || '',
            parents:editItem.parents || 0,
            id:editItem.id || 0,
            task_id:editItem.task_id || 0,
        }
    },
    updated(){
        console.log("Edit form updated", this.editItem);
    },
    methods: {
        preloadPhoto(event: any) {
            const file = event.target.files[0];
            const reader = new FileReader();
            reader.onload = (e: any) => {
                this.photo = e.target.result;
            };
            reader.readAsDataURL(file);
        },
        save() {
            const itemData = {
                id: this.id,
                title: this.title,
                description: this.description,
                date: this.date,
                photo: this.photo,
                parents: this.parents,
                task_id:this.task_id
            };
           
            axiosPro.post('/print_save', itemData, (response) => {                 
                this.$emit('cancel-edit');
                this.$emit('fetchPrints');                 
            });
            
        },
        deleteItem() {
             axiosPro.post('/print_delete', { id: this.id }, () => {
                 this.$emit('cancel-edit');
                 this.$emit('fetchPrints');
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
    position:absolute;
    top:10%;
    left:30%;
    border:solid black 1px;
    padding:20px;
    z-index:99;
    box-shadow:0px 8px 16px 0px rgba(0,0,0,0.2);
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
</style>