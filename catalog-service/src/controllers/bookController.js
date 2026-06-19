const { Op } = require('sequelize');
const Book = require('../models/Book');
const Category = require('../models/Category');

exports.index = async(req,res)=>{

    const books = await Book.findAll({
        include:[Category]
    });

    res.json(books);

}

exports.store = async(req,res)=>{

    const book = await Book.create(req.body);

    res.status(201).json(book);

}

exports.show = async(req,res)=>{

    try{

        const book = await Book.findByPk(
            req.params.id,
            {
                include:[Category]
            }
        );

        if(!book){
            return res.status(404).json({
                message:'Buku tidak ditemukan'
            });
        }

        return res.json(book);

    }catch(error){

        return res.status(500).json({
            message:error.message
        });

    }

}

exports.update = async(req,res)=>{

    try{

        const book = await Book.findByPk(
            req.params.id
        );

        if(!book){
            return res.status(404).json({
                message:'Buku tidak ditemukan'
            });
        }

        await book.update(req.body);

        return res.json({
            message:'Buku berhasil diupdate',
            data:book
        });

    }catch(error){

        return res.status(500).json({
            message:error.message
        });

    }

}

exports.destroy = async(req,res)=>{

    try{

        const book = await Book.findByPk(
            req.params.id
        );

        if(!book){
            return res.status(404).json({
                message:'Buku tidak ditemukan'
            });
        }

        await book.destroy();

        return res.json({
            message:'Buku berhasil dihapus'
        });

    }catch(error){

        return res.status(500).json({
            message:error.message
        });

    }

}

exports.search = async(req,res)=>{

    try{

        const keyword = req.query.q;

        const books = await Book.findAll({

            where:{
                title:{
                    [Op.like]: `%${keyword}%`
                }
            },

            include:[Category]

        });

        return res.json(books);

    }catch(error){

        return res.status(500).json({
            message:error.message
        });

    }

}

exports.reduceStock = async(req,res)=>{

    try{

        const book = await Book.findByPk(
            req.params.id
        );

        if(!book){

            return res.status(404).json({
                message:'Buku tidak ditemukan'
            });

        }

        if(book.stock <= 0){

            return res.status(400).json({
                message:'Stock habis'
            });

        }

        book.stock -= 1;

        await book.save();

        return res.json({
            message:'Stock berhasil dikurangi',
            stock:book.stock
        });

    }catch(error){

        return res.status(500).json({
            message:error.message
        });

    }

}

exports.increaseStock = async(req,res)=>{

    try{

        const book = await Book.findByPk(
            req.params.id
        );

        if(!book){

            return res.status(404).json({
                message:'Buku tidak ditemukan'
            });

        }

        book.stock += 1;

        await book.save();

        return res.json({
            message:'Stock berhasil ditambah',
            stock:book.stock
        });

    }catch(error){

        return res.status(500).json({
            message:error.message
        });

    }

}