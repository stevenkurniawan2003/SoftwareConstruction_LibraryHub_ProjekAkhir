const express = require('express');
const cors = require('cors');

const app = express();

app.use(cors());
app.use(express.json());

app.use('/api/categories',
require('./routes/categoryRoutes'));

app.use('/api/books',
require('./routes/bookRoutes'));

module.exports = app;