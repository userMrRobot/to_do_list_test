# ToDo List - Laravel 10 + Docker

Простое приложение для управления задачами.

## Быстрый старт

1. **Клонируйте репозиторий**
   ```bash
        git clone https://github.com/userMrRobot/to_do_list_test.git
        перейди в папку проекта если не в ней
        cd to_do_list_test
   

2. **Настройте окружение**

   ```bash
        cp .env.example .env
Отредактируйте файл .env и установите следующие настройки:

        APP_URL=http://localhost:8022/
        DB_CONNECTION=mysql
        DB_HOST=db_mob_api
        DB_PORT=3306
        DB_DATABASE=MobApi
        DB_USERNAME=root
        DB_PASSWORD=root


3. **Запустите Docker**

   ```bash
        docker-compose up -d --build

4. **Установите зависимости и настройте приложение**

   ```bash
        docker exec -it app_mob_api bash
   входим в контейнер
        composer install
   устанавливаем зависимости самого проекта
        php artisan key:generate
   генерируем ключ проекта
        php artisan migrate
   создаем бд и миграции
        exit
   выходим из контейнера
        sudo chmod 777 -R storage/.
   даем все права на папку storage и все что в ней для коректной работы

## API Документация

На текущий момент API не требует аутентификации.   
Base URL   http://localhost:8022/api/v1/

1. #### Получить все задачи
    ```http
    GET http://localhost:8022/api/v1/tasks/
    
    Ответ:
    
    
    {
        "id": 1,
        "title": "1я задача",
        "description": "описание 1й задачи",
        "status": "Задача создана",
        "time": "17 часов назад"
     }
    ```
2. #### Создать новую задачу
    
   ```http
    POST http://localhost:8022/api/v1/tasks/
    Content-Type: application/json
   
    {
        "title": "Новая задача",
        "description": "Описание задачи",
        "status": 0
    }
    ```
Обязательные поля:  
title (string) - Название задачи

Опциональные поля:  
description (string) - Описание задачи  
status (boolean) - Статус выполнения (0 - задача создана, 1 - задача выполнена)

Ответ:
   ```http
    
    {
        "id": 1,
        "title": "1я задача",
        "description": "описание 1й задачи",
        "status": "Задача создана",
        "time": "17 часов назад"
    
    }
   ```   

3. #### Получить задачу по ID
    ```http
    GET  http://localhost:8022/api/v1/tasks/1
   
   Ответ:
    {
        "id": 1,
        "title": "1я задача",
        "description": "описание 1й задачи",
        "status": "Задача создана",
        "time": "17 часов назад"
    }
    ``` 

4. #### Обновить задачу по ID

    ```http
        PUT  http://localhost:8022/api/v1/tasks/1
        Обязательные заголовки: 
        Content-Type: application/json   
        Accept: application/json
   
        Запрос
        {
            
            "title": "1я задача обновлена",
            "description": "описание 1й обновленной задачи",
            "status": 1,
            
        }
   
        Ответ
   
        {
            "id": 1,
            "title": "1я задача обновлена",
            "description": "описание 1й обновленной задачи",
            "status": "Задача выполнена",
            "time": "1 секунду назад"
        }
    ``` 


5. #### Удалить задачу по ID
    ```http
    DELETE  http://localhost:8022/api/v1/tasks/1
   
   Ответ:
   
    {
        "Сообщение": "Задача удалена"
    }
    ``` 
