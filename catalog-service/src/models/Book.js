const { DataTypes } = require('sequelize');
const sequelize = require('../config/database');
const Category = require('./Category');

const Book = sequelize.define('Book',{
    title:DataTypes.STRING,
    author:DataTypes.STRING,
    publisher:DataTypes.STRING,
    publication_year:DataTypes.INTEGER,
    stock:DataTypes.INTEGER
},{
    tableName:'books',

    timestamps:true,

    createdAt:'created_at',
    updatedAt:'updated_at'
});

Book.belongsTo(Category,{
    foreignKey:'category_id'
});

Category.hasMany(Book,{
    foreignKey:'category_id'
});

module.exports = Book;