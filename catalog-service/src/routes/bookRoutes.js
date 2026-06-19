const express = require('express');
const router = express.Router();

const controller =
require('../controllers/bookController');

router.get('/',controller.index);
router.post('/',controller.store);
router.get('/search',controller.search);
router.get('/:id',controller.show);
router.put('/:id',controller.update);
router.delete('/:id',controller.destroy);
router.put('/:id/reduce-stock',controller.reduceStock);
router.put('/:id/increase-stock',controller.increaseStock);

module.exports = router;