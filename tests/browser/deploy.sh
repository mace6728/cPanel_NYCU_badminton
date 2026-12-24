#!/bin/bash
# What cPanel does on "Deploy HEAD Commit": run the tasks in .cpanel.yml.
set -e
sed -n 's/^    - //p' .cpanel.yml > /tmp/tasks.sh
. /tmp/tasks.sh
