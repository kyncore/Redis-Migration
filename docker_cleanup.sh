#!/bin/bash

# Check if the container exists
container_exists=$(docker ps -a -q -f name=node_app)

if [ ! -z "$container_exists" ]; then
    echo "Stopping container node_app..."
    docker stop node_app
    echo "Removing container node_app..."
    docker rm node_app
else
    echo "Container node_app does not exist."
fi

# Check if the image exists
image_exists=$(docker images -q node_app:latest)

if [ ! -z "$image_exists" ]; then
    echo "Removing image node_app:latest..."
    docker rmi node_app:latest
else
    echo "Image node_app:latest does not exist."
fi
