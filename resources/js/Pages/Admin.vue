<script setup lang="ts">
import Header from '../components/Header.vue';
import axiosPro from '../libraries/axiosPro';
import {renderDate} from '../libraries/myDate';
</script>
<template>
    <Header title="WebLab - Admin" :role="role" :auth="auth"></Header>
    <h1>Admin</h1>
    <div v-if="editUser!=null" class="edit-form">
        <div style="text-align:right">
            <button @click="editUser=null">close</button>        
        </div>
        <table>
            <tbody>
                <tr>
                    <td><label>Name</label></td>
                    <td>{{editUser.name}}</td>
                </tr>
                <tr>
                    <td><label>Email</label></td>
                    <td>{{editUser.email}}</td>
                </tr>
                <tr>
                    <td><label>isAdmin</label></td>
                    <td><input type="checkbox" v-model="editUser.admin"/></td>
                </tr>
                <tr>
                    <td>
                        <label>Disk quota</label>
                    </td>
                    <td>
                        <input type="range" min="0" max="200" step="1" class="range-input" v-model="editUser.quota"/>
                        <span class="range-value">{{editUser.quota}}</span>
                    </td>
                </tr>
                <tr>
                    <td><button @click="()=>save()">save</button></td>
                    <td></td>
                </tr>
            </tbody>
        </table>       
    </div>
    <div v-if="editImagesUid!=null && Object.keys(editImages).length>0" class="edit-form">
        <table>
            <caption>Excess images</caption>
            <tbody>
            <tr v-for="(image,i) in editImages">
                <td>
                    {{i+1}}
                </td>
                <td>
                    <img :src="image" class="excess-image"/>
                </td>
                <td>
                    <button @click="()=>deleteImage(image)">delete</button>
                </td>
            </tr>
            </tbody>
        </table>
    </div>

    <table border=1 class="users-table">
        <tbody>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Email</th>
                <th>Created</th>
                <th>Updated</th>
                <th>Images</th>
                <th>Admin</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
            </tr>
            <tr v-for="user in users">
                <td>{{user.id}}</td>
                <td>{{user.name}}</td>
                <td>{{user.email}}</td>
                <td>{{renderDate(user.created_at)}}</td>
                <td>{{renderDate(user.updated_at)}}</td>
                <td @click="()=>showImages(user.id)">Total:<b>{{user.images.count}}</b> Size:<b>{{userImagesSize(user.images.size)}}</b> Quota:<b>{{user.quota}}mb</b></td>
                <td>{{user.roles.includes('admin')}}</td>
                <td>
                    <button @click="()=>startTestSession(user.id)" v-if="test_user_session!=user.id">start session</button>
                    <button @click="()=>endTestSession(user.id)" v-if="test_user_session==user.id" style="color:red">end session</button>
                </td>
                <td><button @click="()=>edit(user.id)">edit</button></td>
            </tr>
        </tbody>
    </table>
</template>
<script lang="ts">
const testSessionKey='test_user_session';
export default {
    name:'Admin',
    props:['role','auth'],
    data(){
        return {
            users:[],
            editUser:null,
            editImagesUid:null,
            editImages:[],
            isChecked:true,
            test_user_session:axiosPro.testUid.get()           
        };
    },
    methods:{
        save(){
            axiosPro.post('/api/admin_user_save', this.editUser, (response)=>{
                this.editUser=null;      
                this.getUsers();
            });       
        },
        edit(uid){
            const user=this.users.filter((u)=>u.id==uid)[0];
            this.editUser={
                id:user.id,
                name:user.name,
                email:user.email,
                admin:user.roles.includes('admin'),
                quota:user.quota
            };
                 
        },
        deleteImage(imageUrl){
            console.log("DeleteImage", imageUrl);
            axiosPro.post('/api/admin_user_image_delete', {userId:this.editImagesUid,image:imageUrl}, (response)=>{
                 console.log("DeleteImage", response);
                this.editImages=this.editImages.filter((image)=>image!=imageUrl);               
            });
        },
        showImages(uid){
            console.log("showImages", uid);
            axiosPro.post('/api/admin_user_images', {id:uid}, (response)=>{
                
                this.editImagesUid=uid;
                this.editImages=response.data.images;
                console.log("showImagesDone", this.editImagesUid, Object.keys(this.editImages).length);
            });       
        },
       
        userImagesSize(size){            
            const number=size/1048576;
            const formatter = new Intl.NumberFormat('en-US', {
                style: 'decimal',
                minimumFractionDigits: 1,
                maximumFractionDigits: 1
            });
            
            return formatter.format(number)+'mb';
            
        },
        getUsers(){
            axiosPro.post("/api/users",{},(response)=>{
                this.users=response.data.users;
            });
        },

        startTestSession(uid){            
            this.test_user_session=axiosPro.testUid.set(uid);
        },

        endTestSession(uid){                        
            this.test_user_session=axiosPro.testUid.delete();
        }
      
    },
    mounted(){
        this.getUsers();
    }   
};
</script>
<style scope>
.users-table{
    margin:40px auto 0 auto;
    border-collapse: collapse; 
}
.users-table td{
    padding:5px;
    border:solid gray 1px;
}
.edit-form{
    width:600px;
    position:absolute;
    border:Solid black 1px;
    left:calc(50% - 300px);
    background:white;
    z-index:999;
    top:30%;
    padding:30px;
}
.edit-form table{
    width:100%;
}
.edit-form table caption{
    border:dotted gray 1px;
    font-weight:bold;
    margin-bottom:10px;
}
.edit-form table tr{
    border-bottom:dashed gray 1px;
}
.edit-form table tr:last-child{
    border-bottom:0;
}
.excess-image{
    height:100px;
}
.range-input{
    width:90%;
}
.range-value{
    width:35px;
    border-radius:3px;
    border:solid gray 1px;
    display:inline-block;
}
</style>