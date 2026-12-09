#!/bin/bash

echo "🧪 Testing Streamflix Setup..."
echo ""

echo "1. Checking containers..."
docker ps --format "table {{.Names}}\t{{.Status}}" 2>/dev/null || echo "   Docker not running or containers not started"
echo ""

echo "2. Checking database seed data..."
if docker ps | grep -q PHP; then
    COUNT=$(docker exec PHP php bin/console doctrine:query:sql "SELECT COUNT(*) FROM user_account" 2>/dev/null | grep -o '[0-9]*' | tail -1 || echo "0")
    echo "   User accounts found: $COUNT (expected: 8)"
else
    echo "   PHP container not running"
fi
echo ""

echo "3. Testing API endpoint..."
if curl -s http://localhost:8081/api/titles > /dev/null 2>&1; then
    echo "   ✅ API is responding"
    TITLE_COUNT=$(curl -s http://localhost:8081/api/titles | grep -o '"id"' | wc -l | tr -d ' ')
    echo "   Titles available: $TITLE_COUNT (expected: 25)"
else
    echo "   ❌ API is not responding"
fi
echo ""

echo "✅ Quick test complete!"
