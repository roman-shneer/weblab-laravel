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

mongoimport --uri "$URI" --collection roles --file /import_data/roles.json

