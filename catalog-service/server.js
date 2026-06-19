require('dotenv').config();

const app = require('./src/app');
const sequelize =
require('./src/config/database');

sequelize.sync();

app.listen(process.env.PORT,()=>{

    console.log(
        `Catalog Service running on port ${process.env.PORT}`
    );

});