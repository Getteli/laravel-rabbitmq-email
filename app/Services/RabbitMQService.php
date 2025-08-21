<?php

namespace App\Services;

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

class RabbitMQService
{
    protected $connection;
    protected $channel;

    public function __construct()
    {
        // Conecta ao RabbitMQ usando as configurações do .env
        $this->connection = new AMQPStreamConnection(
            config('rabbitmq.host'),
            config('rabbitmq.port'),
            config('rabbitmq.user'),
            config('rabbitmq.password')
        );

        // Abre um canal de comunicação
        $this->channel = $this->connection->channel();

        // Declara a fila (cria se não existir)
        $this->channel->queue_declare(config('rabbitmq.queue'), false, true, false, false);
    }

    /**
     * Envia uma mensagem para o RabbitMQ.
     *
     * @param string $message
     */
    public function sendMessage($message)
    {
        // Cria uma nova mensagem
        $msg = new AMQPMessage($message, ['delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT]);

        // Publica a mensagem na fila
        $this->channel->basic_publish($msg, '', config('rabbitmq.queue'));
    }

    /**
     * Fecha a conexão
     */
    public function close()
    {
        $this->channel->close();
        $this->connection->close();
    }
}
