const mysql = require('mysql2');
const redis = require('redis');
const dotenv = require('dotenv');

// Load environment variables from .env file
dotenv.config();

// MySQL configuration
const mysqlConfig = {
  host: process.env.MYSQL_HOST || 'localhost',
  user: process.env.MYSQL_USER || 'eccube_db_user',
  password: process.env.MYSQL_PASSWORD || 'password',
  database: 'fukui_stg_db'
};

// Redis configuration
const redisHost = process.env.REDIS_HOST || 'localhost';
const redisPort = process.env.REDIS_PORT || 6379;

// Function to fetch data from MySQL
function fetchDataFromMySQL() {
  return new Promise((resolve, reject) => {
    const connection = mysql.createConnection(mysqlConfig);

    connection.query(
      'SELECT id, user_id FROM dtb_user WHERE user_id IS NOT NULL',
      (err, rows, fields) => {
        if (err) {
          reject(err);
        } else {
          const columnNames = fields.map(field => field.name);
          resolve({ rows, columnNames });
        }
      }
    );

    connection.end();
  });
}

// Function to cache data to Redis
function cacheToRedis(data, columns) {
  return new Promise((resolve, reject) => {
    const client = redis.createClient({ host: redisHost, port: redisPort });

    client.on('error', (err) => {
      reject(`Redis error: ${err}`);
    });

    data.forEach((row) => {
      const rowData = {};

      // Create a dictionary of column names and values
      columns.forEach((col, index) => {
        rowData[col] = row[index];
      });

      // Use 'id' as the key for the Redis cache
      const key = `id:${rowData.id}`;
      console.log(`Setting Redis key: ${key} with data:`, rowData);

      // Store the row data in Redis as a hash
      client.hmset(key, rowData, (err, response) => {
        if (err) {
          reject(`Error storing in Redis: ${err}`);
        }
      });
    });

    // Wait until all operations are done
    setTimeout(() => {
      client.quit();
      resolve('Data cached to Redis successfully.');
    }, 2000); // Timeout to allow Redis operations to complete
  });
}

// Main function
async function main() {
  try {
    const { rows, columnNames } = await fetchDataFromMySQL();

    if (rows.length > 0) {
      await cacheToRedis(rows, columnNames);
    } else {
      console.log('No data found in MySQL.');
    }
  } catch (err) {
    console.error('Error:', err);
  }
}

// Run the main function
main();