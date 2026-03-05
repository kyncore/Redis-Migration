up-python: 
	docker stop python_app
	docker rm python_app
	docker rmi python_app:latest
	docker compose -f docker-compose.python.yml up -d  --force-recreate 
	# docker exec -it python_app bash
up-node: 
	docker stop node_app
	docker rm node_app
	docker rmi node_app:latest
	docker compose -f docker-compose.node.yml up -d  --force-recreate 
	# docker exec -it node_app bash
up-php: 
	docker stop php_app
	docker rm php_app
	docker rmi php_app:latest
	docker compose -f docker-compose.php.yml up -d  --force-recreate 
	# docker exec -it php_app bash