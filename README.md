## Caveats and improvements to make:
- I decided not to implement a service for push notifications as they were not mentioned in the original brief.
- As the code does not connect to a real service for sending emails/SMS, or a real database to store the messages, there were no "real" Id's to work with to put into the `messageId`s of the messages, so to dummy this, I decided to use `bin2hex(random_bytes(16));` as a randomised GUID.
- The class `SendingException` was mentioned in an existing docblock, but I did not implement this. This is because to do so, would require making a dummy SMS/Email service which could potentially fail, and at that point, it wouldn't be much simpler than just implementing the real real functionality with a 3rd party API to actually send emails/SMS messages.
- I have also opted not to check for the correctness of an email address or phone number. This would be simple enough to do with regex, but given the lack of requirements to do so, and how a recipient is just a string, and was described in the existing docblock simply as "The recipient of the notification", rather than "The recipient's email address or phone number" I am under the assumption that in practice, this service would retrieve that information from a database using the recipient's GUID, username or some other identifier.

## test cases covered:
- Sending an email with the email sending service
- Sending an SMS with the email sending service
- Sending an email with the SMS sending service
- Sending an SMS with the SMS sending service
- Sending an email with the Notification sending service
- Sending an SMS with the Notification sending service
- Sending a Push with the Notification sending service
- Sending an email to no-one with the Notification sending service
- Sending a blank email to with the Notification sending service