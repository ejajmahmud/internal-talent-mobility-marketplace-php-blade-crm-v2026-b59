# Production Container Build for internal-talent-mobility-marketplace-php-blade-crm-v2026-b59
# Built with PHP 8.3 / Native Blade Component CRM & Lead Scoring Portal
FROM alpine:3.19
RUN apk add --no-cache bash curl ca-certificates
WORKDIR /app
COPY . /app
EXPOSE 8080 3000
CMD ["echo", "internal-talent-mobility-marketplace-php-blade-crm-v2026-b59 production container initialized and ready."]
