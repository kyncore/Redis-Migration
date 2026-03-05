import mysql.connector
import redis
import os

mysql_config = {
    'host': os.getenv('MYSQL_HOST'),
    'user': os.getenv('MYSQL_USER'),
    'password': os.getenv('MYSQL_PASSWORD'),
    # 'database': os.getenv('MYSQL_DATABASE')
    'database': 'fukui_stg_db'
}

# Redis connection
redis_host = os.getenv('REDIS_HOST')
redis_port = int(os.getenv('REDIS_PORT'))

def fetch_data_from_mysql():
    connection = mysql.connector.connect(**mysql_config)
    cursor = connection.cursor()
    cursor.execute("SELECT id, user_id FROM dtb_user WHERE user_id IS NOT NULL")  
    rows = cursor.fetchall()
    column_names = [desc[0] for desc in cursor.description]
    connection.close()
    return rows, column_names
def cache_to_redis(data: list[tuple], columns: list[str]) -> None:
    """
    Cache data to Redis, with each column name as the Redis key and the column value as the Redis value.
    
    Args:
        data (list[tuple]): A list of tuples fetched from MySQL.
        columns (list[str]): The list of column names from the MySQL query result.
    """
    r = redis.Redis(host=redis_host, port=redis_port)  # Adjust redis_host and redis_port
    
    for row in data:
        if row is None:
            continue  # Skip None rows
        
        # For each row, create a dictionary of column names and their corresponding values
        row_data = {columns[i]: row[i] for i in range(len(columns))}
        
        # Assuming the 'id' column can be used as the Redis key
        key = f"id:{row_data['id']}"
        print(f"Setting Redis key: {key} with data: {row_data}")
        
        # Set the row data in Redis (you can use HSET or SET depending on your needs)
        r.hset(key, mapping=row_data)  # Store the data as a hash

    print("Data cached to Redis successfully.")

def ddcache_to_redis(data: list[tuple[int, int]]) -> None:
    """
    Cache the data from MySQL to Redis.
    
    Args:
        data (list[tuple[int, int]]): A list of tuples from MySQL, where each tuple contains the id and user_id.
    """
    r = redis.Redis(host=redis_host, port=redis_port)
    for row in data:
        if row is None:
            row = ""
        key = f"id:{row[0]}"
        print("Key:", key)
        print("Row:", row)
        # r.set(f"user:{row[0]}", row[1])
        data_dict = {
            'id': row[0],
            'user_id': row[1]
        }
        
        # Cache the data to Redis using HSET (hash set)
        r.hset(key, mapping=data_dict)

        r.hset(key, row)    
    print("Data cached to Redis successfully.")

def main():
    data,columns = fetch_data_from_mysql()
    if data:
        cache_to_redis(data,columns)
    else:
        print("No data found in MySQL.")

# if __name__ == "__main__":
#     main()