//const { MongoClient } = require('mongodb');
import { MongoClient } from 'mongodb'

// Connection URI
const uri = "mongodb://root:root@127.0.0.1:27017/admin"; // Adjust as necessary

async function run() {
    const client = new MongoClient(uri);

    try {
        // Connect to the MongoDB cluster
        await client.connect();

        // Create a new database and collection
        const database = client.db("weblab");
        await database.command({
            createUser: "root",
            pwd: "root", // Use a strong password
            roles: [{ role: "readWrite", db: "weblab" }]
        });
        console.log("User created!");
        const users = database.collection("users");
        await users.insertOne({ name: "test1", email: 'test1@gmail.com' });
        await users.insertOne({ name: "test2", email: 'test2@gmail.com' });

        const roles = database.collection("roles");
        await roles.insertOne({ name: 'admin', 'guard_name': 'web' });

        /*
        const categories = database.collection("categories");

        // Insert a document
        await categories.insertOne({ id: "1", name: "Category1" });
        console.log("Category added!");
        const leads = database.collection("leads");
        await leads.insertOne({ id: "-2tgvQVmxMKhsBckdyFrYfGvurc-WC3v", date: new Date() });
        console.log("Leads added!");
        const strains = database.collection("strains");
        const result = await strains.insertOne({ id: 68, name: "A+", description: "The origin of the strain known as ", images: ['68.jpg'], updated: "2024-10-20T09:03:39.000Z", status: true, cats: [1], parents: [] });
        const result2 = await strains.insertOne({ id: 1, name: "Hillbilly", description: "The origin of the strain known as ", images: ['1.jpg'], updated: "2024-10-20T09:03:39.000Z", status: true, cats: [1], parents: [] });
        console.log("Strains added!", result, result2);        
        const users = database.collection("users");

        const suggestions = database.collection("suggestions");

        const result1 = await suggestions.insertOne({

            id: -1,
            data: JSON.stringify({
                action: 'suggest',
                item: {
                    id: -1,
                    name: 'test',
                    name_alter: "",
                    description: 'asdd',
                    cats: [],
                    images: [],
                    image: "",
                    parents: [],
                    genus: 0,
                    url: "",
                    note: "Iso of Iso"

                }

            }),
            updated: new Date().toISOString().slice(0, 19).replace('T', ' ')
        });*/
        //console.log("Suggestions added!", result1);     

    } finally {
        // Close the connection
        await client.close();
    }
}

run().catch(console.error);