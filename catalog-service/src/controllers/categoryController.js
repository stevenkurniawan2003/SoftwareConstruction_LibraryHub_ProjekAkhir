const Category = require('../models/Category');

exports.index = async(req,res)=>{

    const categories = await Category.findAll();

    res.json(categories);

}

exports.store = async(req,res)=>{

    const category = await Category.create({
        name:req.body.name
    });

    res.status(201).json(category);

}

exports.show = async(req,res)=>{

    const category =
    await Category.findByPk(req.params.id);

    if(!category){
        return res.status(404).json({
            message:'Kategori tidak ditemukan'
        });
    }

    res.json(category);

}

exports.update = async(req,res)=>{

    const category =
    await Category.findByPk(req.params.id);

    if(!category){
        return res.status(404).json({
            message:'Kategori tidak ditemukan'
        });
    }

    await category.update({
        name:req.body.name
    });

    res.json({
        message:'Kategori berhasil diupdate'
    });

}

exports.destroy = async(req,res)=>{

    const category =
    await Category.findByPk(req.params.id);

    if(!category){
        return res.status(404).json({
            message:'Kategori tidak ditemukan'
        });
    }

    await category.destroy();

    res.json({
        message:'Kategori berhasil dihapus'
    });

}
