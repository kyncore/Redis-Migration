# Use official Node.js image as base
FROM node:16

# Set the working directory
WORKDIR /usr/src/app

# Copy package.json and package-lock.json
COPY package*.json ./

# Install dependencies
RUN npm install

# Copy all the remaining files
COPY . .

# Expose the application port (optional)
EXPOSE 8080

# Run the application
# CMD ["node", "migrate.js"]
