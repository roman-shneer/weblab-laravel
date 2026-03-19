# Define database and user credentials
DB_NAME="weblab"
DB_USER="node"
DB_PASSWORD="node"

# Connect to MongoDB and execute the commands
mongosh -u root -p root --authenticationDatabase "admin" <<EOF
use $DB_NAME
db.createUser({
  user: "$DB_USER",
  pwd: "$DB_PASSWORD",
  roles: [ { role: "readWrite", db: "$DB_NAME" } ]
})
EOF
URI="mongodb://$DB_USER:$DB_PASSWORD@localhost:27017/$DB_NAME?authSource=$DB_NAME"

mongoimport --uri "$URI" --collection prints --file /import_data/prints.json
mongoimport --uri "$URI" --collection role_user --file /import_data/role_user.json
mongoimport --uri "$URI" --collection roles --file /import_data/roles.json
mongoimport --uri "$URI" --collection sessions --file /import_data/sessions.json
mongoimport --uri "$URI" --collection settings --file /import_data/settings.json
mongoimport --uri "$URI" --collection tasks --file /import_data/tasks.json
mongoimport --uri "$URI" --collection users --file /import_data/users.json

#mongorestore --uri "mongodb://node:node@localhost:27017/mycopedia" /import_data/categories.bson
#mongorestore --uri "mongodb://node:node@localhost:27017/mycopedia" /import_data/leads.bson
#mongorestore --uri "mongodb://node:node@localhost:27017/mycopedia" /import_data/strains.bson
#mongorestore --uri "mongodb://node:node@localhost:27017/mycopedia" /import_data/suggestions.bson
#mongorestore --uri "mongodb://node:node@localhost:27017/mycopedia" /import_data/users.bson


