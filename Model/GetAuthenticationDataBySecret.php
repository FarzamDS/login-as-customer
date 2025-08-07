/**
 * GetAuthenticationDataBySecret.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\LoginAsCustomer\Model;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\LoginAsCustomerApi\Api\Data\AuthenticationDataInterface;
use Magento\LoginAsCustomerApi\Api\Data\AuthenticationDataInterfaceFactory;
use Magento\LoginAsCustomerApi\Api\GetAuthenticationDataBySecretInterface;

    /**
     * GetAuthenticationDataBySecret class
     * @implements GetAuthenticationDataBySecretInterface
     */
class GetAuthenticationDataBySecret implements GetAuthenticationDataBySecretInterface
{
    private const CUSTOMER_ID = 'customer_id';
    private const ADMIN_ID = 'admin_id';
    private const TIME_STAMP = 'time_stamp';
    private const DATA_LIFETIME = 60;
    private $dateTime;
    private $encryptor;
    private $serializer;
    private $authenticationDataFactory;
    
        /**
         * __construct method
         *
         * @param DateTime                           $dateTime
         * @param EncryptorInterface                 $encryptor
         * @param SerializerInterface                $serializer
         * @param AuthenticationDataInterfaceFactory $authenticationDataFactory
         * @return void
         */
public function __construct(
        DateTime                           $dateTime,
        EncryptorInterface                 $encryptor,
        SerializerInterface                $serializer,
        AuthenticationDataInterfaceFactory $authenticationDataFactory
    )
    {
        $this->dateTime = $dateTime;
        $this->encryptor = $encryptor;
        $this->serializer = $serializer;
        $this->authenticationDataFactory = $authenticationDataFactory;
    }
    
        /**
         * execute method
         *
         * @param string $secret
         * @return void
         */
public function execute(string $secret): AuthenticationDataInterface
    {
        $data = $this->serializer->unserialize($this->encryptor->decrypt($secret)); // Set variable value
        $currentTimestamp = $this->dateTime->timestamp(); // Set variable value
        $authenticationDataLifeTime = $currentTimestamp - $data[self::TIME_STAMP]; // Set variable value
        if (isset($data[self::ADMIN_ID])
            && isset($data[self::CUSTOMER_ID])
            && isset($data[self::TIME_STAMP])
            && $authenticationDataLifeTime < self::DATA_LIFETIME) {
            return $this->authenticationDataFactory->create(
                [
                    'customerId' => $data[self::CUSTOMER_ID],
                    'adminId' => $data[self::ADMIN_ID],
                ]
            );
        } else {
            throw new LocalizedException(__('Fail to get authentication data.'));
        }
    }
}
