<?php

namespace Swis\McpClient\Requests;

/**
 * DTO for the initialized notification
 */
class InitializedNotificationRequest extends BaseRequest
{
    /**
     * @param array|null $_meta Optional metadata
     */
    public function __construct(
        protected ?array $_meta = null
    ) {
        $this->method = 'notifications/initialized';
    }

    /**
     * {@inheritdoc}
     */
    public function toArray(): array
    {
        $params = [];

        if ($this->_meta !== null) {
            $params['_meta'] = $this->_meta;
        }

        return $params;
    }

    /**
     * A JSON-RPC notification carries no id; servers treat a message with an id as a request.
     *
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        $data = parent::jsonSerialize();
        unset($data['id']);

        return $data;
    }
}
